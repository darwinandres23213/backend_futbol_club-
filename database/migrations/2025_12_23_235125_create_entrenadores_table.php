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
        // Crear tabla entrenadores solo si no existe
        if (!Schema::hasTable('entrenadores')) {
            Schema::create('entrenadores', function (Blueprint $table) {
                $table->id();
                $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
                $table->string('licencia')->unique();
                $table->integer('años_experiencia')->default(0);
                $table->string('especialidad')->nullable();
                $table->text('certificaciones')->nullable();
                $table->timestamps();
            });
        } else {
            // Si la tabla ya existe, solo agregar la columna licencia si no existe
            if (!Schema::hasColumn('entrenadores', 'licencia')) {
                Schema::table('entrenadores', function (Blueprint $table) {
                    $table->string('licencia')->unique()->after('usuario_id');
                });
            }
        }
        
        // Agregar foreign key de entrenador_id en equipos solo si no existe
        // Usar DB::statement para evitar problemas con foreign keys existentes
        if (Schema::hasTable('equipos') && Schema::hasColumn('equipos', 'entrenador_id')) {
            try {
                Schema::table('equipos', function (Blueprint $table) {
                    // Intentar agregar la foreign key, pero no fallar si ya existe
                    $table->foreign('entrenador_id')
                        ->references('id')
                        ->on('entrenadores')
                        ->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Si la foreign key ya existe, ignorar el error
                // Esto puede pasar si la migración se ejecutó parcialmente antes
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrenadores');
    }
};

