<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodCrew extends Model
{
    protected $table = 'b0132_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
