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
        Schema::create('entrenadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->string('licencia')->unique();
            $table->integer('años_experiencia')->default(0);
            $table->string('especialidad')->nullable();
            $table->text('certificaciones')->nullable();
            $table->timestamps();
        });
        
        // Agregar foreign key de entrenador_id en equipos después de crear entrenadores
        Schema::table('equipos', function (Blueprint $table) {
            $table->foreign('entrenador_id')->references('id')->on('entrenadores')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrenadores');
    }
};

