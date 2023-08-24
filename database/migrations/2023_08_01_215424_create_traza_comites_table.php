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
        Schema::dropIfExists('trazaComites');
        Schema::create('trazaComites', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_traza_comite');
            $table->integer('id_comite');
            $table->date('fecha');
            $table->integer('id_estado_comite');
            $table->string('responsable',20);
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
        Schema::dropIfExists('trazaComites');
    }
};
