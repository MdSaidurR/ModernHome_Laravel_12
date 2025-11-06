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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('customer_order_id');

            // Razorpay fields (not FK)
            $table->string('order_id')->nullable();     // Razorpay order_id
            $table->string('payment_id')->nullable();   // Razorpay payment_id
            $table->string('signature')->nullable();    // Razorpay signature

            $table->enum('mode', ['cod', 'card', 'paypal', 'razorpay']);
            $table->enum('status', ['pending', 'success', 'failed', 'refunded'])->default('pending');

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('customer_order_id')->references('id')->on('customer_orders')->onDelete('restrict');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
