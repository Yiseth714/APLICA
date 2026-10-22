<?php

namespace App\Notifications;

class NovedadInstructor extends NovedadCoordinacion
{
    /**
     * Saludo con el que se inicia el correo dirigido al instructor que
     * registró la novedad.
     */
    protected function saludo(): string
    {
        return 'Hola Instructor/a,';
    }
}
