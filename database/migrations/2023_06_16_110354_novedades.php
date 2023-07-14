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
        //
        Schema::dropIfExists('novedades');
        Schema::create('novedades', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_novedad');
            $table->integer('id_tipo_novedad');
            $table->char('categoria',1);
            $table->integer('id_asistencia');
            $table->integer('id_usuario');
            $table->string('justificacion',500);
            $table->integer('usermod_at');
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_tipo_novedad')->references('id_tipo_novedad')->on('tipo_novedad')->onDelete("restrict");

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
