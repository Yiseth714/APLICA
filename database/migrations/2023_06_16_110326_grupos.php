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
        Schema::dropIfExists('grupos');
        Schema::create('grupos', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_grupo');
            $table->integer('id_ficha_academica');
            $table->integer('id_usuario');
            $table->integer('usermod_at');
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_ficha_academica')->references('id_ficha_academica')->on('ficha_academica')->onDelete("restrict");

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
