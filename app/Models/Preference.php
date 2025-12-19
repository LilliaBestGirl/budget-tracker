<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Preference extends Model
{
    use HasFactory;

    protected $fillable = [
        'currency_id',
        'spending_limit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class)->withDefault([
            'name' => 'US Dollar',
            'symbol' => '$',
        ]);
    }
}
