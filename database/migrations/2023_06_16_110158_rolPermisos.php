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
        Schema::dropIfExists('rolPermisos');
        Schema::create('rolPermisos', function (Blueprint $table) {

            $table->engine="InnoDB";
            $table->integer('id');
            $table->integer('id_rol');
            $table->integer('id_permiso');
            $table->string('usermod_at',20);
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_rol')->references('id_rol')->on('rol')->onDelete("restrict");
            //$table->foreign('id_permiso')->references('id_permiso')->on('permiso')->onDelete("restrict");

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
