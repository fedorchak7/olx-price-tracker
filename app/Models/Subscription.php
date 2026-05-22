<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Subscription extends Model
{
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'listing_id',
        'email',
        'verification_token',
        'email_verified_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function scopeNotifiable(Builder $query): Builder
    {
        return $query
            ->whereNotNull('email_verified_at')
            ->where('is_active', true);
    }

    public function isConfirmed(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function routeNotificationForMail(): string
    {
        return $this->email;
    }
}
