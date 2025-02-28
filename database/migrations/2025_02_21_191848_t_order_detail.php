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
        Schema::create('t_order_detail', function (Blueprint $table) {
            $table->integer('order_id');
            $table->integer('order_detail_id');
            $table->integer('product_id');
            $table->char('product_type', 1)->default(0)->nullable(); //0=>phone, 1=>accessories, 2=>other
            $table->string('product_name', 255)->nullable();
            $table->string('product_code', 100)->nullable();
            $table->string('product_brand', 255)->nullable();
            $table->string('product_model', 255)->nullable();
            $table->string('product_color', 255)->nullable();
            $table->string('product_ram', 255)->nullable();
            $table->string('product_rom', 255)->nullable();
            $table->char('currency_type', 1)->default(0)->nullable(); //0=>THB, 1=>MMK
            $table->decimal('product_cost', 20, 2)->nullable();
            $table->decimal('product_price', 20, 2)->nullable();
            $table->char('product_qty', 1)->default(1)->nullable();
            $table->decimal('total', 20, 2)->nullable();
            $table->char('updated_currency_type', 1)->nullable();
            $table->decimal('converted_total', 20, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['order_id','order_detail_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_order_detail');
    }
};
