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
            $table->char('deserto', 1);
            $table->longText('motivo_desercion');
            $table->date('fdesercion');
            $table->char('posible_desercion', 1);
            $table->longText('motivo_posible_desercion');
            $table->string('id_usuario', 20);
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
