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
        Schema::create('t_cart', function (Blueprint $table) {
            $table->integer('cart_id');
            $table->integer('user_id');
            $table->integer('product_id');
            $table->integer('quantity');
            $table->integer('stock');
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['cart_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_cart');
    }
};
