/*NORMALIZA NOMBRES A MINUSCULAS CON EL PRIMER CARACTER EN MAYUSCULA*/
UPDATE usuarios a set a.nombre = (
SELECT
    CONCAT(
    	UCASE(LEFT(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(b.nombre, ' ', 1), ' ', -1)),' ', 1), 1)),
    	LCASE(SUBSTRING(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(b.nombre, ' ', 1), ' ', -1)),' ', 1), 2)), ' ',
        UCASE(LEFT(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM( SUBSTR( (b.nombre) , LOCATE(' ', (b.nombre) )) ), ' ', 1), ' ', -1)),' ', 1), 1)),
    	LCASE(SUBSTRING(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM( SUBSTR( (b.nombre) , LOCATE(' ', (b.nombre) )) ), ' ', 1), ' ', -1)),' ', 1), 2))
	) Nombre
FROM usuarios b
WHERE
	b.id_usuario = a.id_usuario
)
;
/*NORMALIZA EL APELLIDO A MINUSCULAS CON EL PRIMER CARACTER EN MAYUSCULAS*/
UPDATE usuarios a set a.apellido = (
SELECT
    CONCAT(
    	UCASE(LEFT(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(b.apellido, ' ', 1), ' ', -1)),' ', 1), 1)),
    	LCASE(SUBSTRING(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(b.apellido, ' ', 1), ' ', -1)),' ', 1), 2)), ' ',
        UCASE(LEFT(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM( SUBSTR( (b.apellido) , LOCATE(' ', (b.apellido) )) ), ' ', 1), ' ', -1)),' ', 1), 1)),
    	LCASE(SUBSTRING(SUBSTRING_INDEX((SUBSTRING_INDEX(SUBSTRING_INDEX(TRIM( SUBSTR( (b.apellido) , LOCATE(' ', (b.apellido) )) ), ' ', 1), ' ', -1)),' ', 1), 2))
	) Apellido
FROM usuarios b
WHERE
	b.id_usuario = a.id_usuario
)
;

/* NORMALIZA EL NOMBRE Y LA DESCRIPCION PARA PROGRAMA */
UPDATE programas SET nombre = CONCAT(UCASE(LEFT(nombre, 1)), LCASE(SUBSTRING(nombre, 2)));
UPDATE programas SET descripcion = CONCAT(UCASE(LEFT(descripcion, 1)), LCASE(SUBSTRING(descripcion, 2)));


/*ELIMINA AREA Y TODA DATA RELACIONADA EN CASCADA DE LAS TABLAS HIJAS*/
delete from documentos where id_novedad in (
    select id_novedad from novedades where id_asistencia in (
        select id_asistencia from asistencias where id_ficha_academica in (
            select id_ficha_academica from fichaacademicas where id_programa in(
                select id_programa from programas where id_area in (
                    select id_area from areas where id_area = '70001'
                )
            )
        )
    )
);
delete from novedades where id_asistencia in (
    select id_asistencia from asistencias where id_ficha_academica in (
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '70001'
            )
        )
    )
);
delete from asistencias where id_ficha_academica in (
	select id_ficha_academica from fichaacademicas where id_programa in(
        select id_programa from programas where id_area in (
            select id_area from areas where id_area = '70001'
        )
    )
);
delete from grupos where id_ficha_academica in(
    select id_ficha_academica from fichaacademicas where id_programa in(
        select id_programa from programas where id_area in (
            select id_area from areas where id_area = '70001'
        )
    )
);
delete from fichaacademicas where id_programa in(
	select id_programa from programas where id_area in (
        select id_area from areas where id_area = '70001'
    )
);
delete from programas where id_area in (
	select id_area from areas where id_area = '70001'
);
delete from areas where id_area = '70001';