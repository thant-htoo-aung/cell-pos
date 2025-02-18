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
        Schema::create('t_main_category', function (Blueprint $table) {
            $table->integer('main_category_id');
            $table->string('main_category_name', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['main_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_main_category');
    }
};
