<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('stripe_id')->nullable()->index();
            $table->string('pm_type')->nullable();
            $table->string('pm_last_four', 4)->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('subscription_tier', ['basic', 'standard', 'premium'])->nullable();
            $table->enum('subscription_status', [
                'active', 'trialing', 'past_due', 'canceled', 'incomplete'
            ])->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_id','pm_type','pm_last_four',
                'trial_ends_at','room_id','subscription_tier','subscription_status'
            ]);
        });
    }
};