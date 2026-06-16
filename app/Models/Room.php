<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'description', 'room_number', 'tier',
        'price_monthly', 'floor', 'is_available',
        'stripe_price_id', 'amenities',
    ];

    protected $casts = [
        'amenities'    => 'array',
        'is_available' => 'boolean',
        'price_monthly'=> 'decimal:2',
    ];

    // Map tiers to Stripe price env keys
    public static function stripePriceForTier(string $tier): string
    {
        return match($tier) {
            'basic'    => config('services.stripe.prices.basic'),
            'standard' => config('services.stripe.prices.standard'),
            'premium'  => config('services.stripe.prices.premium'),
            default    => throw new \InvalidArgumentException("Unknown tier: $tier"),
        };
    }

    public function tenant()
    {
        return $this->hasOne(User::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeOfTier($query, string $tier)
    {
        return $query->where('tier', $tier);
    }
}