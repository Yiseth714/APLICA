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
        Schema::dropIfExists('motivoCitaciones');
        Schema::create('motivoCitaciones', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_motivo_citacion');
            $table->char('es_falta', 1);
            $table->string('reglamento', 200);
            $table->integer('solicitante');
            $table->string('justificacion', 2000);
            $table->char('prioridad', 1);
            $table->string('usermod_at',20);
            $table->char('status_at', 1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motivoCitaciones');
    }
};
