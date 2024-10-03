/* ******************************************************************************************************* */
/* PROCEDIMIENTO DE ELIMINACION DE DATOS DE UN MODULO */
/* MODULO DE ASISTENCIA: Este elimina el contenido de novedades, asistencias registradas, grupos usuarios, fichas */
/* academicas, programas, areas y documentos relacionados al modulo */
/* *******************************************************************************************************  */
delete from novedades where id_asistencia in (
    select id_asistencia from asistencias where id_ficha_academica in (
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from asistencias_read where id_asistencia in(
    select id_asistencia from asistencias where id_ficha_academica in (
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from asistencias where id_ficha_academica in (
	select id_ficha_academica from fichaacademicas where id_programa in(
        select id_programa from programas where id_area in (
            select id_area from areas where id_area = '9219'
        )
    )
);
delete from deserciones where id_usuario in (
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from documentos where id_usuario in (
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from visitas where id_usuario in (
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from detalle_practicas where id_practica in (
	select id_practica from practicas where id_ficha_academica in(
		select id_ficha_academica from fichaacademicas where id_programa in(
			select id_programa from programas where id_area in (
				select id_area from areas where id_area = '9219'
			)
		)
	)
);
delete from practicas where id_ficha_academica in(
    select id_ficha_academica from fichaacademicas where id_programa in(
        select id_programa from programas where id_area in (
            select id_area from areas where id_area = '9219'
        )
    )
);
delete from grupos where id_ficha_academica in(
    select id_ficha_academica from fichaacademicas where id_programa in(
        select id_programa from programas where id_area in (
            select id_area from areas where id_area = '9219'
        )
    )
);
delete from users where id_usuario in(
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from usuarios where id_usuario in(
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
        )
    )
);
delete from fichaacademicas where id_programa in(
	select id_programa from programas where id_area in (
        select id_area from areas where id_area = '9219'
    )
);
delete from programas where id_area in (
	select id_area from areas where id_area = '9219'
);
delete from areas where id_area = '9219';


/* ******************************************************************************************************* */
/* PROCEDIMIENTO DE ELIMINACION DE DATOS DE UNA FICHA ACADEMICA*/
/* *******************************************************************************************************  */
delete from novedades where id_asistencia in (
    select id_asistencia from asistencias where id_ficha_academica = '2621337'
);

delete from asistencias_read where id_asistencia in(
    select id_asistencia from asistencias where id_ficha_academica = '2621337'
);

delete from asistencias where id_ficha_academica = '2621337'
;

delete from deserciones where id_usuario in (
    select id_usuario from grupos where id_ficha_academica = '2621337'
);

delete from documentos where id_usuario in (
    select id_usuario from grupos where id_ficha_academica = '2621337'
);

delete from visitas where id_usuario in (
    select id_usuario from grupos where id_ficha_academica= '2621337'
);

delete from detalle_practicas where id_practica in (
	select id_practica from practicas where id_ficha_academica = '2621337'
);

delete from practicas where id_ficha_academica = '2621337'
;

delete from users where id_usuario in(
    select id_usuario from grupos where id_ficha_academica = '2621337'
);

update usuarios set status_at = 'B', usermod_at='SYSTEM' where id_usuario in(
    select id_usuario from grupos where id_ficha_academica = '2621337'
);

delete from grupos where id_ficha_academica = '2621337'
;

delete from usuarios where status_at = 'B' AND usermod_at = 'SYSTEM'
;

delete from fichaacademicas where id_ficha_academica = '2621337'
;

