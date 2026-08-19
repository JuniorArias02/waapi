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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('ciclo_prueba_id')->nullable()->constrained('ciclos_prueba')->onDelete('set null');
            $table->foreignId('requerimiento_id')->nullable()->constrained('requerimientos')->onDelete('set null');
            
            $table->string('tipo', 50);
            $table->string('nombre', 255);
            $table->text('descripcion')->nullable();
            
            $table->string('ruta', 500);
            $table->string('formato', 20);
            
            $table->dateTime('fecha_generacion');
            
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
