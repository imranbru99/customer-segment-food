<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodRecord extends Model
{
    protected $table = 'b0132_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'window_end', 'balance_due', 'source_name'];

    protected $casts = ['window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
