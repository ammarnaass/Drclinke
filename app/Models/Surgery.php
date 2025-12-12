<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surgery extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'surgery_number',
        'patient_id',
        'doctor_id',
        'appointment_id',
        'surgery_type',
        'description',
        'scheduled_date',
        'actual_start',
        'actual_end',
        'duration_minutes',
        'status',
        'operating_room',
        'anesthesia_type',
        'complications',
        'outcome',
        'post_op_instructions',
        'notes',
        'assistant_doctors',
        'nursing_team',
        'cost',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'actual_start' => 'datetime',
        'actual_end' => 'datetime',
        'assistant_doctors' => 'array',
        'nursing_team' => 'array',
        'cost' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($surgery) {
            if (!$surgery->surgery_number) {
                $surgery->surgery_number = 'SRG-' . date('Ymd') . '-' . str_pad(Surgery::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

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

    public function followUps()
    {
        return $this->hasMany(SurgeryFollowUp::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function getDurationAttribute(): ?int
    {
        if ($this->actual_start && $this->actual_end) {
            return $this->actual_start->diffInMinutes($this->actual_end);
        }
        return null;
    }
}
