<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    protected $fillable = [
        'name',
        'comfort_id'
    ];

    public function comfort(): BelongsTo
    {
        return $this->belongsTo(Comfort::class);
    }

    public function application_cars(): HasMany
    {
        return $this->hasMany(ApplicationCar::class);
    }
}
