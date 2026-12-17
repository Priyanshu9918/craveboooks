<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Convert the original INR demo prices to illustrative USD values.
     */
    public function up(): void
    {
        DB::table('books')->update([
            'price' => DB::raw('price / 100.0'),
        ]);

        DB::table('promotion_plans')
            ->where('currency', 'INR')
            ->update([
                'price' => DB::raw('price / 100.0'),
                'currency' => 'USD',
            ]);

        DB::table('promotion_orders')
            ->where('currency', 'INR')
            ->update([
                'amount' => DB::raw('amount / 100.0'),
                'currency' => 'USD',
            ]);
    }

    /**
     * Restore the previous INR demo values.
     */
    public function down(): void
    {
        DB::table('books')->update([
            'price' => DB::raw('price * 100.0'),
        ]);

        DB::table('promotion_plans')
            ->where('currency', 'USD')
            ->update([
                'price' => DB::raw('price * 100.0'),
                'currency' => 'INR',
            ]);

        DB::table('promotion_orders')
            ->where('currency', 'USD')
            ->update([
                'amount' => DB::raw('amount * 100.0'),
                'currency' => 'INR',
            ]);
    }
};
