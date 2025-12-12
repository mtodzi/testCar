<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserComfort extends Model
{
    protected $fillable = [
        'user_id',
        'comfort_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comfort(): BelongsTo
    {
        return $this->belongsTo(Comfort::class);
    }
}
