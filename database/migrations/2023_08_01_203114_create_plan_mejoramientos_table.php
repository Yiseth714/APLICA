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
        Schema::dropIfExists('planMejoramientos');
        Schema::create('planMejoramientos', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_plan_mejoramiento');
            $table->integer('id_comite');
            $table->string('actividad', 300);
            $table->date('fecha_entrega');
            $table->string('responsable',20);
            $table->string('evidencia', 50);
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
        Schema::dropIfExists('planMejoramientos');
    }
};
