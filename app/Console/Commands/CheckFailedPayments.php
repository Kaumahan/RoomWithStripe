<?php
namespace App\Console\Commands;

use App\Models\User;
use App\Jobs\HandleFailedPayment;
use Illuminate\Console\Command;

class CheckFailedPayments extends Command
{
    protected $signature   = 'billing:check-failures';
    protected $description = 'Re-check and auto-cancel subscriptions with 5+ failed payments';

    public function handle(): void
    {
        $users = User::where('subscription_status', 'past_due')
            ->whereHas('paymentFailures', function ($q) {
                $q->where('failure_count', '>=', 5)
                  ->where('auto_cancelled', false);
            })
            ->get();

        $this->info("Found {$users->count()} user(s) to process.");

        foreach ($users as $user) {
            $record = $user->paymentFailures()
                ->where('auto_cancelled', false)
                ->latest()
                ->first();

            if ($record) {
                $this->line("Auto-cancelling subscription for user #{$user->id}");
                // Dispatch the job
                HandleFailedPayment::dispatch(
                    $user,
                    $record->subscription_id,
                    $record->stripe_invoice_id ?? 'manual-check'
                );
            }
        }

        $this->info('Done.');
    }
}