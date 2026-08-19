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
        Schema::create('actividades_ciclo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ciclo_prueba_id')->constrained('ciclos_prueba')->onDelete('cascade');
            
            $table->integer('orden');
            
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            
            $table->string('tipo', 50)->nullable();
            $table->string('resultado', 30)->nullable();
            
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
            
            $table->unique(['ciclo_prueba_id', 'orden']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades_ciclo');
    }
};
