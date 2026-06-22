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
    Schema::create('resultado_imc', function (Blueprint $table) {
        $table->id();
        $table->float('peso');
        $table->float('altura');
        $table->float('imc');
        $table->string('categoria');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultado_i_m_c_s');
    }
};
