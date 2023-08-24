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
        Schema::dropIfExists('detalle_asignaciones');
        Schema::create('detalle_asignaciones', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_detalle_asignacion');
            $table->integer('id_asignacion_ambiente');
            $table->integer('id_numero_placa');
            $table->string('verificacion',1);
            $table->integer('id_tipo_novedad');
            $table->string('novedad',300);
            $table->string('solucionado',1);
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
        Schema::dropIfExists('detalle_asignaciones');
    }
};
