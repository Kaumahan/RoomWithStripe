<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('payment_failed_count')->default(0)->after('remember_token');
            $table->timestamp('last_payment_failed_at')->nullable()->after('payment_failed_count');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['payment_failed_count', 'last_payment_failed_at']);
        });
    }
};