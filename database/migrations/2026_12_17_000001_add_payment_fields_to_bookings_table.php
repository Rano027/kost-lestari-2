<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('payment_amount', 12, 2)->nullable()->after('duration');
            $table->string('payment_method', 30)->nullable()->after('payment_amount');
            $table->string('payment_bank', 30)->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_amount',
                'payment_method',
                'payment_bank',
            ]);
        });
    }
};
