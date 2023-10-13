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
        Schema::table('detalle_practicas', function (Blueprint $table) {
            $table->string('id_usuario_instructor', 200 )->nullable();
            $table->date('fecha_concertacion')->nullable();
            $table->date('fecha_primer_visita')->nullable();
            $table->date('fecha_visita_final')->nullable();
            $table->string('correo_electronico', 100)->nullable();
            $table->string('telefono', 20)->nullable();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
