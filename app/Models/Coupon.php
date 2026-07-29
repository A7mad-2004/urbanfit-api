<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    
    use SoftDeletes;
    protected $fillable = [
        'code',
        'discount_amount',
        'limit_per_user',
        'status',
    ];
}
