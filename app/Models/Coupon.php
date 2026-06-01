<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['coupon_code', 'recipient_name', 'category', 'status', 'scanned_at'];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];
}