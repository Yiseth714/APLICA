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
    | Además, el usuario que registra la novedad (instructor con sesión iniciada)
    | recibe una copia en su propio correo. Se puede desactivar con la variable
    | NOVEDADES_COPIA_INSTRUCTOR=false.
    |
    |NOVEDADES_COPIA_INSTRUCTOR=true
    |
    | Para el tipo de novedad "LLamado de Atención Dos" se envía una copia
    | adicional a un correo fijo de coordinación.
    |
    |NOVEDADES_COPIA_COORDINADOR=nbetancurr@sena.edu.co
    |NOVEDADES_TIPOS_COPIA_COORDINADOR=116
    |
    */

    'novedades' => [
        'correos_coordinacion' => array_values(array_filter(
            array_map('trim', explode(',', (string) env('NOVEDADES_COPIAS_COORDINACION', 'contactocai@sena.edu.co'))),
            fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL)
        )),
        'copiar_instructor' => filter_var(
            env('NOVEDADES_COPIA_INSTRUCTOR', true),
            FILTER_VALIDATE_BOOLEAN
        ),
        'correo_coordinador' => filter_var(
            trim((string) env('NOVEDADES_COPIA_COORDINADOR', 'nbetancurr@sena.edu.co')),
            FILTER_VALIDATE_EMAIL
        ) ?: null,
        'tipos_copia_coordinador' => array_values(array_filter(array_map(
            'intval',
            explode(',', (string) env('NOVEDADES_TIPOS_COPIA_COORDINADOR', '116'))
        ))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ruta de deserción
    |--------------------------------------------------------------------------
    |
    | Destinatarios de las notificaciones al crear una ruta de deserción.
    | coordinación y el personal encargado reciben una copia siempre, exista o
    | no un correo válido en el aprendiz, para que ningún caso quede sin registro.
    |
    |DESERCION_COPIAS_COORDINACION=coordinacion@dominio.com,otro@dominio.com
    |DESERCION_CORREOS_ENCARGADOS=encargado@dominio.com
    |
    */

    'desercion' => [
        'correos_coordinacion' => array_values(array_filter(
            array_map('trim', explode(',', (string) env('DESERCION_COPIAS_COORDINACION', 'contactocai@sena.edu.co'))),
            fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL)
        )),
        'correos_encargados' => array_values(array_filter(
            array_map('trim', explode(',', (string) env('DESERCION_CORREOS_ENCARGADOS', 'pagonzales@sena.edu.co'))),
            fn ($correo) => filter_var($correo, FILTER_VALIDATE_EMAIL)
        )),
    ],

];