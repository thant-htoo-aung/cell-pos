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
        Schema::create('t_setting', function (Blueprint $table) {
            $table->unsignedInteger('setting_id');
            $table->string('shop_name', 255)->nullable();
            $table->string('shop_address', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('shop_ph1', 20)->nullable();
            $table->string('shop_ph2', 20)->nullable();
            $table->string('shop_text', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['setting_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_setting');
    }
};
