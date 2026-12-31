<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FortuneCookieHistory extends Model
{
    public function fortuneCookie(): BelongsTo
    {
        return $this->belongsTo(FortuneCookie::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
