<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerSegmentFoodParty extends Model
{
    protected $table = 'b0132_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'reference_code', 'source_name'];

    protected $casts = [];
}
