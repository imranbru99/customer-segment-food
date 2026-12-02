<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodSupply extends Model
{
    protected $table = 'b0132_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'preferred', 'contact_name', 'min_order', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
