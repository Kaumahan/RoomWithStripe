<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Billable;

    protected $fillable = [
        'name', 'email', 'password',
        'room_id', 'subscription_tier', 'subscription_status',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'trial_ends_at'     => 'datetime',
        'password'          => 'hashed',
    ];

    // Relationships
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function paymentFailures()
    {
        return $this->hasMany(PaymentFailure::class);
    }

    // Helpers
    public function hasActiveSubscription(): bool
    {
        return $this->subscribed('default') && 
               $this->subscription_status === 'active';
    }

    public function isOnTier(string $tier): bool
    {
        return $this->subscription_tier === $tier;
    }

    public function failureCount(): int
    {
        return $this->paymentFailures()
            ->where('auto_cancelled', false)
            ->sum('failure_count');
    }

    public function incrementPaymentFailure(): void
    {
        $this->increment('payment_failed_count');
        $this->update(['last_payment_failed_at' => now()]);

        // Cancel after 5 failed attempts
        if ($this->payment_failed_count >= 5) {
            $this->cancelSubscriptionDueToNonPayment();
        }
    }

    public function resetPaymentFailure(): void
    {
        $this->update([
            'payment_failed_count'   => 0,
            'last_payment_failed_at' => null,
        ]);
    }

    public function cancelSubscriptionDueToNonPayment(): void
    {
        $sub = $this->subscription('default');

        if ($sub && ! $sub->canceled()) {
            $sub->cancelNow(); // immediate — no grace period
        }
    }
}