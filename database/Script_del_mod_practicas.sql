/* ******************************************************************************************************* */
/* PROCEDIMIENTO DE ELIMINACION DE DATOS DE UN MODULO */
/* MODULO DE SEGUIMIENTO A PRACTICAS: Este elimina el contenido del practica de ficha academica, las visitas */
/* y documentos relacionados */
/* *******************************************************************************************************  */
delete from documentos where id_usuario in ( select id_usuario from grupos where id_ficha_academica = '70001' );
delete from visitas where id_usuario in ( select id_usuario from grupos where id_ficha_academica = '70001' );
delete from detalle_practicas where id_practica in ( select id_practica from practicas where id_ficha_academica = '70001' );
delete from practicas where id_ficha_academica = '70001';