<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    protected $fillable = ['code', 'type', 'weight', 'status'];

    // Relasi: 1 Hewan bisa dimiliki oleh banyak Mudhohi (misal sapi patungan 7 orang)
    public function mudhohis(): HasMany
    {
        return $this->hasMany(Mudhohi::class);
    }
}