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
        Schema::dropIfExists('documentos');
        Schema::create('documentos', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_documento');
            $table->string('id_usuario',20);
            $table->char('origen', 3);
            $table->string('nombre',100);
            $table->string('url',255);
            $table->string('usermod_at',20);
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_usuario')->references('id_usuario')->on('novedad')->onDelete("restrict");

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
