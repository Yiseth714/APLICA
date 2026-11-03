<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega el usuario que registró la novedad. Es idempotente porque la
     * tabla "novedades" pertenece al esquema legacy y puede haber sido
     * modificada manualmente en el servidor.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('novedades', 'id_creador')) {
            Schema::table('novedades', function (Blueprint $table) {
                $table->string('id_creador', 20)->nullable();
            });
        }

        if (!Schema::hasColumn('novedades', 'nombre_creador')) {
            Schema::table('novedades', function (Blueprint $table) {
                $table->string('nombre_creador', 200)->nullable();
            });
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX IF NOT EXISTS idx_novedades_id_creador ON novedades (id_creador)');
        }

        // Backfill: usermod_at conserva al creador solo en registros que nunca
        // fueron editados. Los editados quedan nulos para no atribuir el
        // registro a quien lo modificó por última vez.
        DB::table('novedades')
            ->whereNull('id_creador')
            ->whereColumn('created_at', 'updated_at')
            ->update([
                'id_creador' => DB::raw('usermod_at'),
                'nombre_creador' => DB::raw(
                    "(SELECT trim(u.nombre || ' ' || u.apellido) FROM usuarios u WHERE u.id_usuario = novedades.usermod_at)"
                ),
            ]);
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS idx_novedades_id_creador');
        }

        if (Schema::hasColumn('novedades', 'nombre_creador')) {
            Schema::table('novedades', function (Blueprint $table) {
                $table->dropColumn('nombre_creador');
            });
        }

        if (Schema::hasColumn('novedades', 'id_creador')) {
            Schema::table('novedades', function (Blueprint $table) {
                $table->dropColumn('id_creador');
            });
        }
    }
};
