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
        Schema::dropIfExists('detalle_practicas');
        Schema::create('detalle_practicas', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_detalle_practica');
            $table->integer('id_practica');
            $table->string('id_usuario',20);
            $table->string('nit_empresa',15);
            $table->string('nom_empresa',100);
            $table->string('especialidad',100);
            $table->integer('id_tipo_practica');
            $table->date('finicio');
            $table->date('ffin');
            $table->char('jornada',3);
            $table->integer('id_etapa');
            $table->integer('cod_municipio');
            $table->integer('id_estado_practicante');
            $table->date('bitacora');
            $table->string('observacion',1000);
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
        //
    }
};
