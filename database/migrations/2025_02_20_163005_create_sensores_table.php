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
        Schema::create('sensores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['temperatura', 'humedad', 'ph', 'conductividad', 'luz','mq7','mq2','temperatura_agua','tds','temp_agua','nivel_agua','nivel_nutrientes']);
            $table->string('ubicacion');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensores');
    }
};
