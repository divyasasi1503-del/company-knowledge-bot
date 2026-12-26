<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeAnalysis extends Model
{
    protected $tables='resume_analyses';
    protected $fillable = [
        'resume_name',
        'resume_text',
        'job_description',
        'analysis',
    ];

    protected $casts = [
        'analysis' => 'array',
    ];
}
