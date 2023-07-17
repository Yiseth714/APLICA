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
        Schema::dropIfExists('usuarios');
        Schema::create('usuarios', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_usuario');
            $table->integer('id_rol');
            $table->string('nombre',100);
            $table->string('apellido',100);
            $table->string('correo',150);
            $table->integer('telefono');
            $table->string('direccion',255);
            $table->string('foto');
            $table->integer('usermod_at');
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_rol')->references('id_rol')->on('rol')->onDelete("restrict");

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
