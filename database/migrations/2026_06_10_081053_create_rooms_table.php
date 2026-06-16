<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('room_number')->unique();
            $table->enum('tier', ['basic', 'standard', 'premium']);
            $table->decimal('price_monthly', 10, 2);
            $table->integer('floor')->default(1);
            $table->boolean('is_available')->default(true);
            $table->string('stripe_price_id')->nullable(); // Stripe Price ID
            $table->json('amenities')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};