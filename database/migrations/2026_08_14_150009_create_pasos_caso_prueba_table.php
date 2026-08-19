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
        Schema::create('pasos_caso_prueba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caso_prueba_id')->constrained('casos_prueba')->onDelete('cascade');
            
            $table->integer('orden');
            $table->text('descripcion');
            $table->text('resultado_esperado')->nullable();
            
            $table->timestamp('created_at')->nullable();
            
            $table->unique(['caso_prueba_id', 'orden']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasos_caso_prueba');
    }
};
