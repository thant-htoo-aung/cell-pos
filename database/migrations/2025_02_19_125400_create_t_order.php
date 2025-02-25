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
        Schema::create('t_order', function (Blueprint $table) {
            $table->integer('user_id');
            $table->integer('order_id');
            $table->string('order_code')->unique();
            $table->decimal('discount_thb_amount', 20, 2)->nullable();
            $table->decimal('discount_mmk_amount', 20, 2)->nullable();
            $table->decimal('total_thb_amount', 20, 2)->nullable();
            $table->decimal('total_mmk_amount', 20, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['user_id','order_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_order');
    }
};
