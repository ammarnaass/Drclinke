<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Notifications\AppointmentReminderNotification;
use App\Services\SmsSender;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendAppointmentReminders extends Command
{
    protected $signature = 'app:send-appointment-reminders {--hours=24 : Remind appointments occurring within the next N hours}';

    protected $description = 'Send email/SMS appointment reminders to patients and doctors.';

    public function handle(SmsSender $smsSender): int
    {
        $hours = (int) $this->option('hours');
        $from = now();
        $to = now()->addHours($hours);

        $appointments = Appointment::query()
            ->with(['patient', 'doctor.staffProfile'])
            ->where('status', 'scheduled')
            ->whereBetween('scheduled_start', [$from, $to])
            ->orderBy('scheduled_start')
            ->get();

        foreach ($appointments as $appointment) {
            if ($appointment->patient->email) {
                Notification::route('mail', $appointment->patient->email)
                    ->notify(new AppointmentReminderNotification($appointment));
            }

            if ($appointment->doctor->email) {
                $appointment->doctor->notify(new AppointmentReminderNotification($appointment));
            }

            $smsSender->send(
                $appointment->patient->phone,
                __('Reminder: appointment on :date', ['date' => $appointment->scheduled_start->format('Y-m-d H:i')]),
            );

            $smsSender->send(
                $appointment->doctor->staffProfile?->phone,
                __('Reminder: appointment with :patient on :date', ['patient' => $appointment->patient->full_name, 'date' => $appointment->scheduled_start->format('Y-m-d H:i')]),
            );
        }

        $this->info('Reminders sent for '.$appointments->count().' appointments.');

        return self::SUCCESS;
    }
}
