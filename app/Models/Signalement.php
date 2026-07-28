<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    /** @use HasFactory<\Database\Factories\SignalementFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'department_id', 'incident_id', 'description', 'latitude', 'longitude', 'photo',
        'category', 'priority', 'urgency', 'summary', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}
