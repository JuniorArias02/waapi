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
        Schema::create('casos_prueba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('requerimiento_id')->nullable()->constrained('requerimientos')->onDelete('set null');
            
            $table->string('codigo', 50);
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            
            $table->text('precondiciones')->nullable();
            $table->text('resultado_esperado')->nullable();
            
            $table->string('prioridad', 30)->nullable();
            $table->string('tipo', 50)->nullable();
            $table->string('estado', 30);
            
            $table->timestamps();
            
            $table->unique(['proyecto_id', 'codigo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('casos_prueba');
    }
};
