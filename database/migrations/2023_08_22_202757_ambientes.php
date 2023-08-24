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
        Schema::dropIfExists('ambientes');
        Schema::create('ambientes', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->string('id_ambiente',10);
            $table->string('nombre',50);
            $table->string('descripcion',100);
            $table->string('localizacion',50);
            $table->integer('id_tipo_ambiente');
            $table->integer('id_estado_ambiente');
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
        Schema::dropIfExists('ambientes');
    }
};
