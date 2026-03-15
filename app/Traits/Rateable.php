<?php

namespace App\Traits;

use App\Models\Rating;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Rateable
{
    public function ratings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    public function averageRating(): float
    {
        return (float) ($this->ratings()->avg('rating') ?? 0);
    }

    public function sumRating(): float
    {
        return (float) ($this->ratings()->sum('rating') ?? 0);
    }

    public function ratingPercent(int $max = 5): float
    {
        $quantity = $this->ratings()->count();
        $total = $this->sumRating();
        return ($quantity * $max) > 0 ? ($total / ($quantity * $max)) * 100 : 0;
    }

    public function rateOnce(int $rating, ?int $userId = null): Rating
    {
        $userId = $userId ?? auth()->id();
        return $this->ratings()->updateOrCreate(
            ['user_id' => $userId],
            ['rating' => $rating]
        );
    }
}
