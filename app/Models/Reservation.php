<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $fillable = [
        'property_id',
        'user_id',
        'reference',
        'check_in',
        'check_out',
        'guests',
        'total_amount',
        'currency',
        'status',
        'guest_message',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'guests' => 'integer',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            if (! empty($reservation->reference)) {
                return;
            }
            do {
                $ref = strtoupper(Str::random(8));
            } while (self::where('reference', $ref)->exists());
            $reservation->reference = $ref;
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getNightsAttribute(): int
    {
        return max(1, $this->check_in->diffInDays($this->check_out));
    }
}
