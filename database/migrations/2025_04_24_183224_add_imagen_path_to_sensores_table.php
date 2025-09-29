<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sensores', function (Blueprint $table) {
            // Agrega una columna string nullable al final de la tabla
            $table->string('imagen_path')->nullable()->after('estado');
        });
    }

    public function down()
    {
        Schema::table('sensores', function (Blueprint $table) {
            // Remueve la columna si se revierte la migración
            $table->dropColumn('imagen_path');
        });
    }
};
