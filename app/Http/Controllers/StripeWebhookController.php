<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends CashierWebhookController
{
    public function handleWebhook(Request $request): Response
    {
        Log::info("Webhook received");
        return parent::handleWebhook($request);
    }

    protected function handleInvoicePaymentFailed(array $payload): Response
    {
        $customerId = $payload["data"]["object"]["customer"] ?? null;
        if ($customerId) {
            $user = User::where("stripe_id", $customerId)->first();
            if ($user) {
                $user->incrementPaymentFailure();
                Log::warning("Payment failed count: " . $user->payment_failed_count);
            } else {
                Log::error("Stripe Webhook Error: No user found for Stripe ID: " . $customerId);
            }
        }
        
        // Cashier handles the response, or you can return a standard 200 OK
        return new Response('Webhook Handled', 200);
    }

    protected function handleInvoicePaymentSucceeded(array $payload): Response
    {
        $customerId = $payload["data"]["object"]["customer"] ?? null;
        if ($customerId) {
            $user = User::where("stripe_id", $customerId)->first();
            if ($user) {
                $user->resetPaymentFailure();
                Log::info("Payment succeeded");
            }
        }
        
        // Cashier handles the response, or you can return a standard 200 OK
        return new Response('Webhook Handled', 200);
    }
}