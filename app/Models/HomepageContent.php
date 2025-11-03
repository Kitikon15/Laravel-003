<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'general_info',
        'career_opportunities',
        'regular_faculty',
        'special_faculty',
        'laboratories',
        'video_urls',
        'activities',
        'student_works',
        'alumni',
    ];

    protected $casts = [
        'general_info' => 'array',
        'career_opportunities' => 'array',
        'regular_faculty' => 'array',
        'special_faculty' => 'array',
        'laboratories' => 'array',
        'video_urls' => 'array',
        'activities' => 'array',
        'student_works' => 'array',
        'alumni' => 'array',
    ];
}