<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'coverage_area',
        'on_duty',
        'notes',
    ];

    protected $casts = [
        'on_duty' => 'boolean',
    ];
}
