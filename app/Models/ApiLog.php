<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'method',
        'payload',
        'response',
        'status_code',
    ];

    protected $casts = [
        'payload' => 'array',
        'response' => 'array',
    ];
}
