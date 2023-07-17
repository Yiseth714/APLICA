<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


/* RELACIONES DEL MODELO MER (ATENCION: Antes de ejecutar las relaciones se deben de contar con las Primary Key en las tablas)
/*************************************************************************************************************************************************
alter table permisos add primary key(id_permiso);
alter table roles add primary key(id_rol);
alter table rolpermisos add primary key(id);
alter table usuarios add primary key(id_usuario);
alter table areas add primary key(id_area);
alter table programas add primary key(id_programa);
alter table fichaacademicas add primary key(id_ficha_academica);
alter table grupos add primary key(id_grupo);
alter table asistencias add primary key(id_asistencia);
alter table novedades add primary key(id_novedad);
alter table tiponovedades add primary key(id_tipo_novedad);
alter table documentos add primary key(id_documento);

alter table programas add constraint fk_programa_area foreign key (id_area) references areas (id_area);
alter table fichaacademicas add constraint fk_ficha_academica_programa foreign key (id_programa) references programas (id_programa);
alter table asistencias add constraint fk_asistencia_ficha_academica foreign key (id_ficha_academica) references fichaacademicas (id_ficha_academica);
alter table novedades add constraint fk_novedad_asistencia foreign key (id_asistencia) references asistencias (id_asistencia);
alter table novedades add constraint fk_novedad_tipo_novedad foreign key (id_tipo_novedad) references tiponovedades (id_tipo_novedad);
alter table documentos add constraint fk_documento_novedad foreign key (id_novedad) references novedades (id_novedad);
alter table usuarios add constraint fk_usuario_rol foreign key (id_rol) references roles (id_rol);
alter table grupos add constraint fk_grupo_usuario foreign key (id_usuario) references usuarios (id_usuario);
alter table grupos add constraint fk_grupo_ficha_academica foreign key (id_ficha_academica) references fichaacademicas (id_ficha_academica);
alter table rolpermisos add constraint fk_rol_permiso_permiso foreign key (id_permiso) references permisos (id_permiso);
alter table rolpermisos add constraint fk_rol_permiso_rol foreign key (id_rol) references roles (id_rol);
/*************************************************************************************************************************************************
*/

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('id_usuario');
            $table->string('foto');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
