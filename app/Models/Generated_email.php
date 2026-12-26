<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Generated_email extends Model
{
    protected $fillable = [
        'recipient',
        'purpose',
        'tone',
        'key_points',
        'subject',
        'body',
    ];
}
