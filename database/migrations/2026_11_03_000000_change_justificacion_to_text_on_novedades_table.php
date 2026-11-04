<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * La columna "justificacion" era varchar(500) y las justificaciones largas
     * (por ejemplo las de "Llamado de Atención") provocaban un error 500 al
     * insertar. Se cambia a text para que no tenga límite práctico.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('novedades', 'justificacion')) {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            $tipo = DB::table('information_schema.columns')
                ->where('table_name', 'novedades')
                ->where('column_name', 'justificacion')
                ->value('data_type');

            if ($tipo !== 'text') {
                DB::statement('ALTER TABLE novedades ALTER COLUMN justificacion TYPE text');
            }

            return;
        }

        Schema::table('novedades', function (Blueprint $table) {
            $table->text('justificacion')->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('novedades', 'justificacion')) {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE novedades ALTER COLUMN justificacion TYPE varchar(500)');

            return;
        }

        Schema::table('novedades', function (Blueprint $table) {
            $table->string('justificacion', 500)->change();
        });
    }
};
