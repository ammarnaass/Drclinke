<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Notifications\AppointmentScheduledNotification;
use App\Services\SmsSender;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Appointment::class, 'appointment');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Appointment::query()->with(['patient', 'doctor']);

        if ($user->hasRole('Doctor')) {
            $query->where('doctor_id', $user->id);
        }

        if ($user->hasRole('Patient')) {
            $query->whereHas('patient', fn ($q) => $q->where('user_id', $user->id));
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($date = $request->date('date')) {
            $query->whereDate('scheduled_start', $date);
        }

        $appointments = $query->latest('scheduled_start')->paginate(20)->withQueryString();

        return view('appointments.index', [
            'appointments' => $appointments,
        ]);
    }

    public function calendar()
    {
        $this->authorize('viewAny', Appointment::class);

        return view('appointments.calendar');
    }

    public function feed(Request $request)
    {
        $this->authorize('viewAny', Appointment::class);

        $user = Auth::user();

        $start = $request->date('start')?->startOfDay() ?? now()->startOfMonth();
        $end = $request->date('end')?->endOfDay() ?? now()->endOfMonth();

        $query = Appointment::query()
            ->with(['patient', 'doctor'])
            ->whereBetween('scheduled_start', [$start, $end]);

        if ($user->hasRole('Doctor')) {
            $query->where('doctor_id', $user->id);
        }

        if ($user->hasRole('Patient')) {
            $query->whereHas('patient', fn ($q) => $q->where('user_id', $user->id));
        }

        $events = $query->get()->map(function (Appointment $appointment) {
            return [
                'id' => $appointment->id,
                'title' => $appointment->patient->full_name.' - '.$appointment->doctor->name,
                'start' => $appointment->scheduled_start->toIso8601String(),
                'end' => $appointment->scheduled_end->toIso8601String(),
                'url' => route('appointments.edit', $appointment),
            ];
        });

        return response()->json($events);
    }

    public function create()
    {
        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $doctors = User::query()->role('Doctor')->with('staffProfile')->orderBy('name')->get();

        return view('appointments.create', [
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function store(StoreAppointmentRequest $request)
    {
        $data = $request->validated();

        $doctor = User::findOrFail($data['doctor_id']);

        if (! $doctor->hasRole('Doctor')) {
            return back()->withErrors(['doctor_id' => __('Selected user is not a doctor.')])->withInput();
        }

        $start = Carbon::parse($data['scheduled_start']);
        $end = Carbon::parse($data['scheduled_end']);

        $availabilityError = $this->validateDoctorAvailability($doctor, $start, $end);

        if ($availabilityError) {
            return back()->withErrors(['scheduled_start' => $availabilityError])->withInput();
        }

        $appointment = Appointment::create([
            ...$data,
            'status' => $data['status'] ?? 'scheduled',
            'created_by' => Auth::id(),
        ]);

        $appointment->load(['patient', 'doctor']);

        if ($appointment->patient->email) {
            Notification::route('mail', $appointment->patient->email)
                ->notify(new AppointmentScheduledNotification($appointment));
        }

        if ($appointment->doctor->email) {
            $appointment->doctor->notify(new AppointmentScheduledNotification($appointment));
        }

        $sms = app(SmsSender::class);
        $sms->send($appointment->patient->phone, __('Your appointment is scheduled on :date', ['date' => $appointment->scheduled_start->format('Y-m-d H:i')]));
        $sms->send($appointment->doctor->staffProfile?->phone, __('New appointment with :patient on :date', ['patient' => $appointment->patient->full_name, 'date' => $appointment->scheduled_start->format('Y-m-d H:i')]));

        return redirect()->route('appointments.index')->with('success', __('Appointment scheduled successfully.'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);

        return view('appointments.show', [
            'appointment' => $appointment,
        ]);
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);

        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $doctors = User::query()->role('Doctor')->with('staffProfile')->orderBy('name')->get();

        return view('appointments.edit', [
            'appointment' => $appointment,
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $data = $request->validated();

        $doctor = User::findOrFail($data['doctor_id']);

        if (! $doctor->hasRole('Doctor')) {
            return back()->withErrors(['doctor_id' => __('Selected user is not a doctor.')])->withInput();
        }

        $start = Carbon::parse($data['scheduled_start']);
        $end = Carbon::parse($data['scheduled_end']);

        $availabilityError = $this->validateDoctorAvailability($doctor, $start, $end, $appointment->id);

        if ($availabilityError) {
            return back()->withErrors(['scheduled_start' => $availabilityError])->withInput();
        }

        if (($data['status'] ?? $appointment->status) === 'cancelled') {
            $data['cancelled_at'] = $appointment->cancelled_at ?? now();
        } else {
            $data['cancelled_at'] = null;
        }

        $appointment->update($data);

        return redirect()->route('appointments.index')->with('success', __('Appointment updated successfully.'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', __('Appointment removed successfully.'));
    }

    protected function validateDoctorAvailability(User $doctor, Carbon $start, Carbon $end, ?int $ignoreAppointmentId = null): ?string
    {
        $overlapQuery = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->where('status', 'scheduled')
            ->where(function ($q) use ($start, $end) {
                $q->where('scheduled_start', '<', $end)
                    ->where('scheduled_end', '>', $start);
            });

        if ($ignoreAppointmentId) {
            $overlapQuery->where('id', '!=', $ignoreAppointmentId);
        }

        if ($overlapQuery->exists()) {
            return __('Doctor is not available in this time range (overlapping appointment).');
        }

        $workingHours = $doctor->staffProfile?->working_hours;

        if (! empty($workingHours) && is_array($workingHours)) {
            $dayKey = Str::lower($start->format('D'));
            $dayKey = match ($dayKey) {
                'mon' => 'mon',
                'tue' => 'tue',
                'wed' => 'wed',
                'thu' => 'thu',
                'fri' => 'fri',
                'sat' => 'sat',
                'sun' => 'sun',
                default => $dayKey,
            };

            $ranges = $workingHours[$dayKey] ?? [];

            if (is_array($ranges) && count($ranges) > 0) {
                $isWithin = collect($ranges)->contains(function ($range) use ($start, $end) {
                    if (! isset($range['start'], $range['end'])) {
                        return false;
                    }

                    $rangeStart = Carbon::parse($start->toDateString().' '.$range['start']);
                    $rangeEnd = Carbon::parse($start->toDateString().' '.$range['end']);

                    return $start->betweenIncluded($rangeStart, $rangeEnd) && $end->betweenIncluded($rangeStart, $rangeEnd);
                });

                if (! $isWithin) {
                    return __('Appointment is outside doctor working hours.');
                }
            }
        }

        return null;
    }
}
