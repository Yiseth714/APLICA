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
        Schema::dropIfExists('practicas');
        Schema::create('practicas', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_practica');
            $table->integer('id_ficha_academica');
            $table->string('responsable',20);
            $table->string('observacion',300);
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
