<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipApplicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nim',
        'university',
        'major',
        'semester',
        'email',
        'phone',
        'skills',
        'expected_skills',
        'start_date',
        'end_date',
        'duration',
        'document_path',
        'status',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
