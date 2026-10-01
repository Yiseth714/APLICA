<?php

/*
|--------------------------------------------------------------------------
| Correos de las notificaciones
|--------------------------------------------------------------------------
|
| Destinatarios de las notificaciones internas de la aplicación. Se configuran
| por módulo para no tener direcciones fijas dentro de los controladores.
|
| Las listas se escriben en el .env separadas por comas. Las entradas que no
| son correos válidos se descartan al cargar la configuración.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Novedades
    |--------------------------------------------------------------------------
    |
    | Correos de coordinación que reciben una copia de cada novedad registrada.
    | Se envían siempre, exista o no un correo válido en el aprendiz, para que
    | ningún caso quede sin registro.
    |
    |NOVEDADES_COPIAS_COORDINACION=coordinacion@dominio.com,otro@dominio.com
    |
    */

    'novedades' => [
        'correos_coordinacion' => array_values(array_filter(
            array_map('trim', explode(',', (string) env('NOVEDADES_COPIAS_COORDINACION', 'yisethvaleguti@gmail.com'))),
            fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL)
        )),
    ],

];