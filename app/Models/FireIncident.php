<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FireIncident extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reporter_name',
        'phone',
        'location',
        'severity_level',
        'source_risk',
        'near_lpg',
        'priority_level',
        'description',
        'status',
        'latitude',
        'longitude',
        'occurred_at',
    ];

    protected $casts = [
        'near_lpg' => 'boolean',
        'priority_level' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'occurred_at' => 'datetime',
    ];

    public function timelines()
    {
        return $this->hasMany(IncidentTimeline::class)->orderBy('changed_at');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, ?int $userId)
    {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query;
    }
}
