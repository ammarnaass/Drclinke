<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'specialization',
        'license_number',
        'biography',
        'qualifications',
        'experience_years',
        'consultation_fee',
        'work_start_time',
        'work_end_time',
        'working_days',
        'appointment_duration',
        'is_available',
    ];

    protected $casts = [
        'working_days' => 'array',
        'is_available' => 'boolean',
        'consultation_fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function surgeries()
    {
        return $this->hasMany(Surgery::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->user->name ?? '';
    }

    public function isAvailableOn(string $day): bool
    {
        return in_array(strtolower($day), $this->working_days ?? []);
    }

    public function getAvailableTimeSlots(\DateTime $date): array
    {
        $slots = [];
        $start = new \DateTime($date->format('Y-m-d') . ' ' . $this->work_start_time);
        $end = new \DateTime($date->format('Y-m-d') . ' ' . $this->work_end_time);
        
        $bookedAppointments = $this->appointments()
            ->whereDate('appointment_date', $date->format('Y-m-d'))
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->get();
        
        while ($start < $end) {
            $slotTime = $start->format('H:i:s');
            $isBooked = false;
            
            foreach ($bookedAppointments as $appointment) {
                $appointmentTime = date('H:i:s', strtotime($appointment->appointment_date));
                if ($slotTime === $appointmentTime) {
                    $isBooked = true;
                    break;
                }
            }
            
            if (!$isBooked) {
                $slots[] = $start->format('H:i');
            }
            
            $start->modify('+' . $this->appointment_duration . ' minutes');
        }
        
        return $slots;
    }
}
