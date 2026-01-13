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
        Schema::table('fotos_usuario', function (Blueprint $table) {
            // Eliminar columna es_principal
            $table->dropColumn('es_principal');
            
            // Hacer fecha_subida nullable (se establecerá automáticamente en el backend)
            $table->date('fecha_subida')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fotos_usuario', function (Blueprint $table) {
            // Restaurar es_principal
            $table->boolean('es_principal')->default(false)->after('url_foto');
            
            // Restaurar fecha_subida como requerido
            $table->date('fecha_subida')->nullable(false)->change();
        });
    }
};





