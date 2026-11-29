<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega el usuario que postula (opcional) a la tabla de postulaciones.
     */
    public function up(): void
    {
        Schema::table('postulacions', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('convocatoria_id')->constrained()->nullOnDelete();
        });
    }

    /**
     * Elimina la relación con el usuario.
     */
    public function down(): void
    {
        Schema::table('postulacions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};