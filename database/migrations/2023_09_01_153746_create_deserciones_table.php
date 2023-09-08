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
        Schema::dropIfExists('deserciones');
        Schema::create('deserciones', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_desercion');
            $table->string('id_usuario', 20);
            $table->longText('situacion_riesgo');
            $table->longText('causa_situacion_riesgo');
            $table->char('escala_caso', 1);
            $table->string('persona_recibe_caso', 100);
            $table->longText('acciones_adelantadas');
            $table->longText('estado_aprendiz_final_trimestre');
            $table->string('usermod_at', 20);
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
