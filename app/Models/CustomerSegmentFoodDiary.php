<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodDiary extends Model
{
    protected $table = 'b0132_diary';

    protected $fillable = ['entry_title', 'entry_body', 'severity', 'witness_name', 'minutes_spent', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
