<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffProfile extends Model
{
    /** @use HasFactory<\Database\Factories\StaffProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'staff_type',
        'phone',
        'specialization',
        'working_hours',
        'biography',
        'active',
    ];

    protected $casts = [
        'working_hours' => 'array',
        'active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
