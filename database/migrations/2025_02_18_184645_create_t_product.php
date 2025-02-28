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
        Schema::create('t_product', function (Blueprint $table) {
            $table->integer('main_category_id');
            $table->integer('sub_category_id');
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
            $table->integer('product_qty')->default(1)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['main_category_id','sub_category_id','product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_product');
    }
};
