/* *******************************************************************************************************  */
/* ELIMINA AREA Y TODA DATA RELACIONADA EN CASCADA DE LAS TABLAS HIJAS PARA FICHA Y APRENDICES RELACIONADOS */
/* MODULO DE ASISTENCIA*/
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
delete from documentos where id_usuario in (
    select id_usuario from grupos where id_ficha_academica in(
        select id_ficha_academica from fichaacademicas where id_programa in(
            select id_programa from programas where id_area in (
                select id_area from areas where id_area = '9219'
            )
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
