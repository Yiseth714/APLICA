/* ******************************************************************************************************* */
/* LIDERES DE SEGUIMIENTO MULTIPLES - MODULO DE SEGUIMIENTO A PRACTICAS */
/* Crea las tablas pivot para lideres por practica y por aprendiz (detalle_practica). */
/* SIN RLS (se dejo deshabilitado por decision del equipo). */
/* Idempotente: se puede ejecutar varias veces sin errores. */
/* ******************************************************************************************************* */

CREATE TABLE IF NOT EXISTS "practica_lideres" (
    "id_practica" INTEGER NOT NULL,
    "id_usuario" VARCHAR(20) NOT NULL,
    "status_at" CHAR(1) NOT NULL DEFAULT 'A',
    CONSTRAINT "practica_lideres_pkey" PRIMARY KEY ("id_practica", "id_usuario")
);

CREATE TABLE IF NOT EXISTS "detalle_practica_lideres" (
    "id_detalle_practica" INTEGER NOT NULL,
    "id_usuario" VARCHAR(20) NOT NULL,
    "status_at" CHAR(1) NOT NULL DEFAULT 'A',
    CONSTRAINT "detalle_practica_lideres_pkey" PRIMARY KEY ("id_detalle_practica", "id_usuario")
);

-- Permitir cero lideres en las tablas base
ALTER TABLE "practicas" ALTER COLUMN "lider" DROP NOT NULL;
ALTER TABLE "detalle_practicas" ALTER COLUMN "lider" DROP NOT NULL;

-- Migrar lideres existentes a las tablas pivot
INSERT INTO "practica_lideres" ("id_practica", "id_usuario", "status_at")
SELECT "id_practica", "lider", 'A' FROM "practicas" WHERE "lider" IS NOT NULL
ON CONFLICT ("id_practica", "id_usuario") DO NOTHING;

INSERT INTO "detalle_practica_lideres" ("id_detalle_practica", "id_usuario", "status_at")
SELECT "id_detalle_practica", "lider", 'A' FROM "detalle_practicas" WHERE "lider" IS NOT NULL
ON CONFLICT ("id_detalle_practica", "id_usuario") DO NOTHING;