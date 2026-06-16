<?php
namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Cashier\Exceptions\IncompletePayment;

class SubscriptionController extends Controller
{
    // Show available rooms/plans
    public function index()
    {
        $plans = config('plans');
        $rooms = Room::available()
            ->with('tenant')
            ->get()
            ->groupBy('tier');

        return Inertia::render('Subscription/Index', [
            'plans' => $plans,
            'rooms' => $rooms,
        ]);
    }

    // Show Stripe checkout form
    public function checkout(Request $request, string $tier)
    {
        abort_unless(array_key_exists($tier, config('plans')), 404);

        $user = $request->user();

        if (!$user->hasStripeId()) {
            $user->createAsStripeCustomer([
                'name'  => $user->name,
                'email' => $user->email,
            ]);
        }

        $intent = $user->createSetupIntent();

        // Already has active subscription
        if ($user->subscribed('default')) {
            return redirect()->route('subscription.index')
                ->with('error', 'You already have an active subscription.');
        }

        // Find an available room for this tier
        $room = Room::available()->ofTier($tier)->first();
        abort_unless($room, 422, 'No rooms available for this tier.');

        $intent = $user->createSetupIntent();
        $plan   = config("plans.$tier");

        return Inertia::render('Subscription/Checkout', [
            'tier'         => $tier,
            'plan'         => $plan,
            'room'         => $room,
            'intent'       => $intent->client_secret,
            'stripeKey'    => config('services.stripe.key'),
        ]);
    }

    // Process subscription
   public function subscribe(Request $request)
    {
        $request->validate([
            'tier'           => 'required|in:basic,standard,premium',
            'payment_method' => 'required|string',
            'room_id'        => 'required|exists:rooms,id',
        ]);

        $user  = $request->user();
        $tier  = $request->tier;
        $room  = Room::findOrFail($request->room_id);
        $price = config("services.stripe.prices.$tier");

        abort_unless($room->is_available, 422, 'Room is no longer available.');

        try {
            // ✅ Create Stripe customer if not already one
            if (!$user->hasStripeId()) {
                $user->createAsStripeCustomer([
                    'name'  => $user->name,
                    'email' => $user->email,
                ]);
            }

            // Attach payment method
            $user->addPaymentMethod($request->payment_method);

            // Create subscription
            $user->newSubscription('default', $price)
                ->create($request->payment_method);

            $room->update(['is_available' => false]);
            $user->update([
                'room_id'             => $room->id,
                'subscription_tier'   => $tier,
                'subscription_status' => 'active',
            ]);

            return redirect()->route('dashboard')
                ->with('success', "Welcome! Your {$tier} room has been assigned.");

        } catch (IncompletePayment $e) {
            return redirect()->route('cashier.payment', [$e->payment->id]);
        } catch (\Exception $e) {
            report($e);
            return back()->with('error', 'Subscription failed: ' . $e->getMessage());
        }
    }

    // Cancel subscription
    public function cancel(Request $request)
    {
        $user = $request->user();

        if (!$user->subscribed('default')) {
            return back()->with('error', 'No active subscription found.');
        }

        // Cancel at end of billing period
        $user->subscription('default')->cancel();

        return back()->with('success', 
            'Your subscription has been cancelled and will end at the current billing period.');
    }

    // Resume cancelled subscription
    public function resume(Request $request)
    {
        $user = $request->user();
        $sub  = $user->subscription('default');

        if (!$sub || !$sub->onGracePeriod()) {
            return back()->with('error', 'Cannot resume this subscription.');
        }

        $sub->resume();

        $user->update(['subscription_status' => 'active']);

        return back()->with('success', 'Subscription resumed successfully!');
    }

    // Change plan (upgrade/downgrade)
    public function changePlan(Request $request)
    {
        $request->validate([
            'new_tier' => 'required|in:basic,standard,premium',
        ]);

        $user     = $request->user();
        $newTier  = $request->new_tier;
        $newPrice = config("services.stripe.prices.$newTier");

        if ($user->subscription_tier === $newTier) {
            return back()->with('error', 'You are already on this plan.');
        }

        abort_unless($user->subscribed('default'), 422, 'No active subscription.');

        $user->subscription('default')->swap($newPrice);

        $user->update(['subscription_tier' => $newTier]);

        return back()->with('success', "Plan changed to {$newTier} successfully.");
    }

    // Show billing portal
    public function billingPortal(Request $request)
    {
        return $request->user()->redirectToBillingPortal(
            route('subscription.index')
        );
    }
}