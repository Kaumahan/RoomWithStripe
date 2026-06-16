<?php
namespace App\Jobs;

use App\Models\PaymentFailure;
use App\Models\User;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\SubscriptionCancelledNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class HandleFailedPayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private User   $user,
        private string $subscriptionId,
        private string $invoiceId,
    ) {}

    public function handle(): void
    {
        $record = PaymentFailure::firstOrCreate(
            [
                'user_id'         => $this->user->id,
                'subscription_id' => $this->subscriptionId,
                'auto_cancelled'  => false,
            ],
            [
                'failure_count'  => 0,
                'last_failed_at' => now(),
            ]
        );

        $record->increment('failure_count');
        $record->update([
            'stripe_invoice_id' => $this->invoiceId,
            'last_failed_at'    => now(),
        ]);

        $failureCount = $record->failure_count;

        Log::warning("Payment failure #{$failureCount} for user #{$this->user->id}");

        // Notify user of failure
        $this->user->notify(new PaymentFailedNotification(
            $failureCount,
            PaymentFailure::MAX_FAILURES
        ));

        // Mark past_due
        $this->user->update(['subscription_status' => 'past_due']);

        // AUTO-CANCEL at 5 failures
        if ($failureCount >= PaymentFailure::MAX_FAILURES) {
            $this->autoCancelSubscription($record);
        }
    }

    private function autoCancelSubscription(PaymentFailure $record): void
    {
        try {
            // Cancel immediately via Cashier
            $this->user->subscription('default')?->cancelNow();

            // Release room
            if ($this->user->room) {
                $this->user->room->update(['is_available' => true]);
            }

            // Update user state
            $this->user->update([
                'room_id'             => null,
                'subscription_tier'   => null,
                'subscription_status' => 'canceled',
            ]);

            // Mark failure record as auto-cancelled
            $record->update([
                'auto_cancelled' => true,
                'cancelled_at'   => now(),
            ]);

            // Notify user of cancellation
            $this->user->notify(new SubscriptionCancelledNotification(
                reason: 'auto_payment_failure',
                failureCount: PaymentFailure::MAX_FAILURES,
            ));

            Log::info("Subscription auto-cancelled for user #{$this->user->id} after 5 failures.");

        } catch (\Exception $e) {
            Log::error("Auto-cancel failed for user #{$this->user->id}: " . $e->getMessage());
            report($e);
        }
    }
}