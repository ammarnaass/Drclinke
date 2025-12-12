<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'medical_number',
        'name',
        'date_of_birth',
        'age',
        'gender',
        'phone',
        'email',
        'address',
        'emergency_contact',
        'emergency_phone',
        'blood_type',
        'allergies',
        'chronic_diseases',
        'current_medications',
        'insurance_company',
        'insurance_number',
        'notes',
        'avatar',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($patient) {
            if (!$patient->medical_number) {
                $patient->medical_number = 'PAT-' . str_pad(Patient::max('id') + 1, 6, '0', STR_PAD_LEFT);
            }
            
            if ($patient->date_of_birth) {
                $patient->age = now()->diffInYears($patient->date_of_birth);
            }
        });
        
        static::updating(function ($patient) {
            if ($patient->isDirty('date_of_birth') && $patient->date_of_birth) {
                $patient->age = now()->diffInYears($patient->date_of_birth);
            }
        });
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

    public function medicalFiles()
    {
        return $this->hasMany(MedicalFile::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getAgeInYearsAttribute(): int
    {
        return $this->age ?? 0;
    }
}
