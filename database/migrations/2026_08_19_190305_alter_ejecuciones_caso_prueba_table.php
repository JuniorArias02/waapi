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
        Schema::table('ejecuciones_caso_prueba', function (Blueprint $table) {
            $table->dateTime('fecha_ejecucion')->nullable()->change();
            
            // Regla de integridad importante: Un caso no puede estar dos veces en el mismo ciclo (idempotencia)
            $table->unique(['ciclo_prueba_id', 'caso_prueba_id'], 'ejecucion_ciclo_caso_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
