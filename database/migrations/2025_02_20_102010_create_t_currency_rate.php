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
        Schema::create('t_currency_rate', function (Blueprint $table) {
            $table->integer('currency_rate_id');
            $table->decimal('thb_rate', 10, 2)->nullable();
            $table->decimal('mmk_rate', 10, 2)->nullable();
            $table->string('updated_by', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->primary(['currency_rate_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_currency_rate');
    }
};
