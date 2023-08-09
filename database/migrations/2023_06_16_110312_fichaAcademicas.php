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
        Schema::dropIfExists('fichaAcademicas');
        Schema::create('fichaAcademicas', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_ficha_academica');
            $table->integer('id_programa');
            $table->date('finicio');
            $table->date('ffin');
            $table->string('descripcion',255);
            $table->string('usermod_at',20);
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_programa')->references('id_programa')->on('programa')->onDelete("restrict");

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
