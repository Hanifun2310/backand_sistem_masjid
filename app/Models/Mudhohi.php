<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mudhohi extends Model
{
    protected $fillable = ['animal_id', 'name', 'phone_number', 'address'];

    // Relasi: Mudhohi terikat ke 1 Hewan
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}