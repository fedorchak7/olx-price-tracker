<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'url_hash',
        'title',
        'current_price',
        'previous_price',
        'currency',
        'status',
        'last_checked_at',
    ];

    protected function casts(): array
    {
        return [
            'current_price' => 'decimal:2',
            'previous_price' => 'decimal:2',
            'status' => ListingStatus::class,
            'last_checked_at' => 'datetime',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function priceChanges(): HasMany
    {
        return $this->hasMany(PriceChange::class);
    }

    public function scopeTrackable(Builder $query): Builder
    {
        return $query
            ->where('status', ListingStatus::Active)
            ->whereHas('subscriptions', fn (Builder $q) => $q->notifiable());
    }

    public static function hashUrl(string $url): string
    {
        if (preg_match('/-ID(\w+)\.html/i', $url, $match)) {
            return md5('olx-ad:'.$match[1]);
        }

        return md5($url);
    }
}
