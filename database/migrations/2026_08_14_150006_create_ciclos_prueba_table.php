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
        Schema::create('ciclos_prueba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            $table->foreignId('version_id')->nullable()->constrained('versiones')->onDelete('set null');
            
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            
            $table->string('tipo', 50)->nullable();
            $table->string('estado', 30);
            
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            
            $table->text('objetivo')->nullable();
            $table->text('alcance')->nullable();
            $table->text('conclusion')->nullable();
            
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ciclos_prueba');
    }
};
