<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionHistory extends Model
{
    protected $fillable = [
        'document_id',
        'question',
        'answer',
        'source_page',
        'confidence_score',
    ];
}