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
        Schema::create('b_m_i_records', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->nullable();

    $table->float('weight');

    $table->float('height');

    $table->float('bmi');

    $table->string('category');

    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('b_m_i_records');
    }
};
