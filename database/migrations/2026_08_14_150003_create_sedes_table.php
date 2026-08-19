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
        Schema::create('sedes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyecto_id')->constrained('proyectos')->onDelete('cascade');
            
            $table->string('nombre', 150);
            $table->string('codigo', 50);
            
            $table->string('direccion', 255)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('departamento', 100)->nullable();
            
            $table->string('contacto', 150)->nullable();
            $table->string('telefono', 50)->nullable();
            
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);
            
            $table->timestamps();
            
            $table->unique(['proyecto_id', 'codigo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sedes');
    }
};
