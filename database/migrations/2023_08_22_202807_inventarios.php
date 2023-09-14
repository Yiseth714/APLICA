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
        Schema::dropIfExists('inventarios');
        Schema::create('inventarios', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->string('id_numero_placa',100);
            $table->string('nombre',100);
            $table->string('descripcion',255);
            $table->integer('id_categoria');
            $table->integer('id_ambiente');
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
        Schema::dropIfExists('inventarios');
    }
};
