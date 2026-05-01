<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = [
        'name', 'brand', 'address', 'city', 'latitude', 'longitude',
        'regular_price', 'premium_price', 'diesel_price', 'amenities',
        'rating', 'open_24_hours', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'open_24_hours' => 'boolean',
            'verified_at' => 'datetime',
            'regular_price' => 'decimal:2',
            'premium_price' => 'decimal:2',
            'diesel_price' => 'decimal:2',
            'rating' => 'decimal:1',
        ];
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class)->latest('recorded_at');
    }

    public function priceReports(): HasMany
    {
        return $this->hasMany(PriceReport::class)->latest();
    }

    public function priceAlerts(): HasMany
    {
        return $this->hasMany(PriceAlert::class)->latest();
    }
}
