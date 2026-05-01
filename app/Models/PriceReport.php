<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceReport extends Model
{
    protected $fillable = [
        'station_id', 'reporter_name', 'regular_price', 'premium_price',
        'diesel_price', 'amenities', 'service_quality', 'service_rating',
        'queue_time_minutes', 'comment',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'premium_price' => 'decimal:2',
            'diesel_price' => 'decimal:2',
            'amenities' => 'array',
            'service_rating' => 'integer',
            'queue_time_minutes' => 'integer',
        ];
    }

    public function serviceScore(): int
    {
        if (is_numeric($this->service_rating)) {
            return match ((int) $this->service_rating) {
                5 => 12,
                4 => 8,
                3 => 3,
                2 => -4,
                1 => -10,
                default => 0,
            };
        }

        return match ($this->service_quality) {
            'good' => 10,
            'okay' => 4,
            'poor' => -8,
            default => 0,
        };
    }

    public function serviceLabel(): string
    {
        if (is_numeric($this->service_rating)) {
            return $this->service_rating.' star'.((int) $this->service_rating === 1 ? '' : 's');
        }

        return $this->service_quality ? ucfirst($this->service_quality) : 'N/A';
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }
}
