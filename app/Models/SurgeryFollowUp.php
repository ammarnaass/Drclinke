<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurgeryFollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'surgery_id',
        'follow_up_date',
        'condition_assessment',
        'pain_level',
        'mobility_status',
        'wound_condition',
        'recommendations',
        'next_steps',
        'examined_by',
    ];

    protected $casts = [
        'follow_up_date' => 'date',
    ];

    public function surgery()
    {
        return $this->belongsTo(Surgery::class);
    }

    public function examiner()
    {
        return $this->belongsTo(Doctor::class, 'examined_by');
    }
}
