<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotion_orders', function (Blueprint $table): void {
            $table->string('payment_reference', 60)->nullable()->change();
            $table->timestamp('confirmed_at')->nullable()->change();
            $table->string('payment_provider', 16)->default('demo');
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        DB::table('promotion_orders')
            ->whereNull('payment_reference')
            ->orWhereNull('confirmed_at')
            ->get(['id'])
            ->each(function (object $order): void {
                DB::table('promotion_orders')
                    ->where('id', $order->id)
                    ->update([
                        'payment_reference' => 'ROLLBACK-'.Str::uuid(),
                        'confirmed_at' => now(),
                        'status' => 'failed',
                    ]);
            });

        Schema::table('promotion_orders', function (Blueprint $table): void {
            $table->dropUnique(['stripe_checkout_session_id']);
            $table->dropUnique(['stripe_payment_intent_id']);
            $table->dropColumn(['payment_provider', 'stripe_checkout_session_id', 'stripe_payment_intent_id']);
            $table->string('payment_reference', 60)->nullable(false)->change();
            $table->timestamp('confirmed_at')->nullable(false)->change();
        });
    }
};
