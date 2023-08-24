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
        Schema::dropIfExists('municipios');
        Schema::create('municipios', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('cod_municipio');
            $table->integer('id_municipio');
            $table->integer('id_departamento');
            $table->string('nombre',100);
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
