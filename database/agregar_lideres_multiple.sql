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

-- Permitir detalle_practicas incompletas al crearse junto con la practica (los datos por aprendiz se
-- completan despues en el formulario de detalle-practica). Solo quita NOT NULL a columnas existentes.
DO $$
DECLARE
    col TEXT;
    cols TEXT[] := ARRAY['id_tipo_practica', 'fecha', 'hinicio', 'hfin', 'observacion'];
BEGIN
    FOREACH col IN ARRAY cols LOOP
        IF EXISTS (
            SELECT 1 FROM information_schema.columns
            WHERE table_schema = 'public'
              AND table_name   = 'detalle_practicas'
              AND column_name  = col
              AND is_nullable  = 'NO'
        ) THEN
            EXECUTE format('ALTER TABLE "detalle_practicas" ALTER COLUMN %I DROP NOT NULL', col);
        END IF;
    END LOOP;
END $$;