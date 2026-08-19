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
        Schema::create('requerimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('sede_id')->nullable()->constrained('sedes')->onDelete('set null');
            
            $table->string('codigo', 50);
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            
            $table->string('tipo', 30);
            $table->string('prioridad', 30);
            $table->string('estado', 30);
            
            $table->string('solicitante', 150)->nullable();
            
            $table->date('fecha_solicitud')->nullable();
            $table->date('fecha_resolucion')->nullable();
            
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
        Schema::dropIfExists('requerimientos');
    }
};
