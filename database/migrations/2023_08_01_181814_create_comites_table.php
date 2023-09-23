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
        Schema::dropIfExists('comites');
        Schema::create('comites', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_comite');
            $table->string('nombre_aprendiz',100);
            $table->date('finicio');
            $table->char('hora',5);
            $table->longText('descargos');
            $table->longText('reglamento');
            $table->integer('id_tipo_decision');
            $table->string('decision', 2000);
            $table->string('apelacion', 2000);
            $table->integer('id_estado_comite');
            $table->integer('id_motivo_citacion');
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
        Schema::dropIfExists('comites');
    }
};
