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
        Schema::create('evidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('incidencia_id')->nullable()->constrained('incidencias')->onDelete('set null');
            $table->foreignId('ejecucion_id')->nullable()->constrained('ejecuciones_caso_prueba')->onDelete('set null');
            $table->foreignId('actividad_ciclo_id')->nullable()->constrained('actividades_ciclo')->onDelete('set null');
            
            $table->string('nombre', 255);
            $table->string('nombre_original', 255)->nullable();
            $table->string('ruta', 500);
            
            $table->string('tipo', 100)->nullable();
            $table->string('extension', 20)->nullable();
            $table->bigInteger('tamano_bytes')->nullable();
            
            $table->text('descripcion')->nullable();
            
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidencias');
    }
};
