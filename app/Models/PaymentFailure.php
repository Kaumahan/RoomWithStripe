<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentFailure extends Model
{
    const MAX_FAILURES = 5;

    protected $fillable = [
        'user_id', 'subscription_id', 'stripe_invoice_id',
        'failure_count', 'last_failed_at', 'auto_cancelled', 'cancelled_at',
    ];

    protected $casts = [
        'last_failed_at' => 'datetime',
        'cancelled_at'   => 'datetime',
        'auto_cancelled' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}