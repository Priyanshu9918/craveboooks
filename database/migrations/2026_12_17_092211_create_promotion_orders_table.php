<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('promotion_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->restrictOnDelete();
            $table->foreignId('promotion_plan_id')->constrained()->restrictOnDelete();
            $table->string('order_number', 40)->unique();
            $table->date('promotion_date');
            $table->decimal('amount', 10, 2);
            $table->char('currency', 3)->default('USD');
            $table->string('status', 24)->default('confirmed');
            $table->string('payment_reference', 60)->unique();
            $table->timestamp('confirmed_at');
            $table->timestamps();
            $table->index(['author_id', 'created_at']);
            $table->index(['promotion_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_orders');
    }
};
