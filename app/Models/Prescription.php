<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'prescription_date',
        'medications',
        'dosage',
        'instructions',
        'duration_days',
        'valid_until',
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'valid_until' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function isValid(): bool
    {
        return $this->valid_until && $this->valid_until >= now();
    }
}
