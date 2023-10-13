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
        Schema::dropIfExists('programas');
        Schema::create('programas', function (Blueprint $table) {
            
            $table->engine="InnoDB";
            $table->integer('id_programa');
            $table->integer('id_area');
            $table->string('nombre',100);
            $table->string('descripcion',100);
            $table->string('coordinador',20);
            $table->string('usermod_at',20);
            $table->char('status_at',1);
            $table->timestamps();

            //$table->foreign('id_area')->references('id_area')->on('area')->onDelete("restrict");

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
