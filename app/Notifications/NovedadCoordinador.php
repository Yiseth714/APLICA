<?php

namespace App\Notifications;

class NovedadCoordinador extends NovedadCoordinacion
{
    /**
     * Saludo con el que se inicia el correo dirigido al coordinador/a que
     * recibe la copia de la novedad.
     */
    protected function saludo(): string
    {
        return 'Hola Coordinador/a,';
    }
}
