/* ******************************************************************************************************* */
/* PROCEDIMIENTO DE ELIMINACION DE DATOS DE UN MODULO */
/* MODULO DE COMITE: este elimina el contenido de solicitudes, comites, agendamientos y planes de mejoramiento */
/* *******************************************************************************************************  */
delete from agendas where id_comite in ( select id_comite from comites where id_comite = '5' );
delete from partes where id_comite in ( select id_comite from comites where id_comite = '5' );
delete from planmejoramientos where id_comite in ( select id_comite from comites where id_comite = '5' );
delete from planmejoramientos where id_comite in ( select id_comite from comites where id_comite = '5' );
delete from motivocitaciones where id_motivo_citacion in ( select id_motivo_citacion from comites where id_comite = '5' );
delete from comites where id_comite = '5';



