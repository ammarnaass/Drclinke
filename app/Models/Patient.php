<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'created_by',
        'medical_record_number',
        'full_name',
        'date_of_birth',
        'age',
        'gender',
        'phone',
        'email',
        'address',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    protected function age(): Attribute
    {
        return Attribute::make(
            get: function ($value, array $attributes) {
                if (! is_null($value)) {
                    return (int) $value;
                }

                if (empty($attributes['date_of_birth'])) {
                    return null;
                }

                return Carbon::parse($attributes['date_of_birth'])->age;
            },
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function surgeries()
    {
        return $this->hasMany(Surgery::class);
    }

    public function diagnoses()
    {
        return $this->hasMany(Diagnosis::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function medicalFiles()
    {
        return $this->hasMany(MedicalFile::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
