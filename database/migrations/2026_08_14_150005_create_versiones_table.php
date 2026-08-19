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
        Schema::create('versiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            
            $table->string('nombre', 100);
            $table->string('version', 50);
            
            $table->text('descripcion')->nullable();
            
            $table->date('fecha_lanzamiento')->nullable();
            
            $table->string('estado', 30);
            
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
            
            $table->unique(['proyecto_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('versiones');
    }
};
