<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodCash extends Model
{
    protected $table = 'b0132_cash';

    protected $fillable = ['money_title', 'net_amount', 'money_state', 'chase_on', 'receipt_sent', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
