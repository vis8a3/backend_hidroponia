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
        Schema::create('alertas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sensor_id');
            $table->string('tipo'); // Ejemplo: 'Temperatura', 'Humedad', 'pH'
            $table->text('mensaje');
            $table->boolean('resuelta')->default(false);
            $table->timestamp('fecha_hora')->useCurrent();
            $table->timestamps();

            // Relación con la tabla de sensores
            $table->foreign('sensor_id')->references('id')->on('sensores')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertas');
    }
};
