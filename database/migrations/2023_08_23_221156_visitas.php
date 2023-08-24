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
        Schema::dropIfExists('visitas');
        Schema::create('visitas', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_visita');
            $table->integer('id_detalle_practica');
            $table->date('fecha');
            $table->string('atendido',150);
            $table->string('observaciones',1000);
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
