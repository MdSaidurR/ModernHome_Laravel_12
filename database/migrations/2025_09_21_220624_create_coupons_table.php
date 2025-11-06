<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
            Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percent']);
            $table->decimal('value');
            $table->decimal('cart_value');
            $table->date('start_date');
            $table->date('expiry_date');
            $table->string('status')->default('draft');
            $table->timestamps();
        });

    }


    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
