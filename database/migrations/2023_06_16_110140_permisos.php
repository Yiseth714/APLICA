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
        Schema::dropIfExists('permisos');
        Schema::create('permisos', function (Blueprint $table) {

            $table->engine="InnoDB";
            $table->integer('id_permiso');
            $table->integer('id_rol');
            $table->integer('id_modulo');
            $table->integer('id_formulario');
            $table->char('lectura',1);
            $table->string('usermod_at',20);
            $table->char('status_at',1);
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
