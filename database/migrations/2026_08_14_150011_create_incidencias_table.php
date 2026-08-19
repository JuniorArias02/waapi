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
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('requerimiento_id')->nullable()->constrained('requerimientos')->onDelete('set null');
            $table->foreignId('caso_prueba_id')->nullable()->constrained('casos_prueba')->onDelete('set null');
            $table->foreignId('ejecucion_id')->nullable()->constrained('ejecuciones_caso_prueba')->onDelete('set null');
            $table->foreignId('sede_id')->nullable()->constrained('sedes')->onDelete('set null');
            
            $table->string('codigo', 50);
            $table->string('titulo', 200);
            $table->text('descripcion');
            
            $table->text('pasos_reproduccion')->nullable();
            $table->text('resultado_esperado')->nullable();
            $table->text('resultado_obtenido')->nullable();
            
            $table->string('severidad', 30);
            $table->string('prioridad', 30);
            $table->string('estado', 30);
            
            $table->dateTime('fecha_reporte');
            $table->dateTime('fecha_resolucion')->nullable();
            
            $table->text('solucion_aplicada')->nullable();
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
            
            $table->unique(['proyecto_id', 'codigo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};
