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
        Schema::create('ejecuciones_caso_prueba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ciclo_prueba_id')->constrained('ciclos_prueba')->onDelete('cascade');
            $table->foreignId('caso_prueba_id')->constrained('casos_prueba')->onDelete('cascade');
            $table->foreignId('sede_id')->nullable()->constrained('sedes')->onDelete('set null');
            
            $table->string('resultado', 30);
            $table->text('observaciones')->nullable();
            
            $table->dateTime('fecha_ejecucion');
            $table->integer('duracion_segundos')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ejecuciones_caso_prueba');
    }
};
