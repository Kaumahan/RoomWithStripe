<?php
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use Inertia\Inertia;

// Stripe webhook (no CSRF, no auth)
Route::post('stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])
    ->name('cashier.webhook');

// Public routes
Route::get('/', fn() => Inertia::render('Welcome'))->name('welcome');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn() => Inertia::render('Dashboard'))
        ->name('dashboard');

         Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Subscription routes
    Route::prefix('subscription')->name('subscription.')->group(function () {
        Route::get('/',                 [SubscriptionController::class, 'index'])        ->name('index');
        Route::get('/checkout/{tier}',  [SubscriptionController::class, 'checkout'])    ->name('checkout');
        Route::post('/subscribe',       [SubscriptionController::class, 'subscribe'])   ->name('subscribe');
        Route::post('/cancel',          [SubscriptionController::class, 'cancel'])      ->name('cancel');
        Route::post('/resume',          [SubscriptionController::class, 'resume'])      ->name('resume');
        Route::post('/change-plan',     [SubscriptionController::class, 'changePlan'])  ->name('change-plan');
        Route::get('/billing-portal',   [SubscriptionController::class, 'billingPortal'])->name('billing-portal');
    });
});

require __DIR__.'/auth.php';    