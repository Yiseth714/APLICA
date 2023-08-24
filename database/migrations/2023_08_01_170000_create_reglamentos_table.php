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
        Schema::dropIfExists('reglamentos');
        Schema::create('reglamentos', function (Blueprint $table) {

            $table->engine = "InnoDB";
            $table->integer('id_reglamento');
            $table->string('capitulo', 5);
            $table->string('articulo', 7);
            $table->string('descripcion', 500);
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
        Schema::dropIfExists('reglamentos');
    }
};
