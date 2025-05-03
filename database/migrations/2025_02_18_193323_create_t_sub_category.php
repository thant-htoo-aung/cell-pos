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
        Schema::create('t_sub_category', function (Blueprint $table) {
            $table->integer('sub_category_id');
            $table->integer('main_category_id');
            $table->string('sub_category_name', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['sub_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_sub_category');
    }
};
