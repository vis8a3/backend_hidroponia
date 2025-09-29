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
        Schema::create('registros_riego', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cultivo_id');
            $table->dateTime('fecha_hora');
            $table->enum('tipo', ['manual', 'automatico'])->default('automatico');
            $table->integer('duracion')->comment('Duración en minutos');
            $table->float('cantidad_agua')->comment('Litros de agua utilizados');
            $table->timestamps();

            // Relación con la tabla cultivos
            $table->foreign('cultivo_id')->references('id')->on('cultivos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_riego');
    }
};
