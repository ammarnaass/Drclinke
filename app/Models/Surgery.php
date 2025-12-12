<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surgery extends Model
{
    /** @use HasFactory<\Database\Factories\SurgeryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'surgery_type',
        'surgery_date',
        'results',
        'recovery_status',
        'report_text',
    ];

    protected $casts = [
        'surgery_date' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function medicalFiles()
    {
        return $this->morphMany(MedicalFile::class, 'fileable');
    }
}
