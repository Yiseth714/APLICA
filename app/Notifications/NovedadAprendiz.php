<?php

namespace App\Notifications;

use App\Models\Asistencia;
use App\Models\Fichaacademica;
use App\Models\Novedade;
use App\Models\Tiponovedade;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NovedadAprendiz extends Notification
{
    use Queueable;

    /**
     * @var Novedade
     */
    protected $novedad;

    /**
     * @var Usuario
     */
    protected $usuario;

    /**
     * @var Asistencia|null
     */
    protected $asistencia;

    /**
     * @var Tiponovedade|null
     */
    protected $tipoNovedad;

    /**
     * @var Fichaacademica|null
     */
    protected $ficha;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        Novedade $novedad,
        Usuario $usuario,
        ?Asistencia $asistencia = null,
        ?Tiponovedade $tipoNovedad = null,
        ?Fichaacademica $ficha = null
    ) {
        $this->novedad = $novedad;
        $this->usuario = $usuario;
        $this->asistencia = $asistencia;
        $this->tipoNovedad = $tipoNovedad;
        $this->ficha = $ficha;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $tipoNovedadNombre = $this->tipoNovedad ? $this->tipoNovedad->nombre : $this->novedad->id_tipo_novedad;
        $fichaCodigo = $this->ficha
            ? $this->ficha->id_ficha_academica
            : ($this->asistencia ? $this->asistencia->id_ficha_academica : null);

        $mail = (new MailMessage)
            ->subject('Nueva novedad registrada')
            ->greeting('Hola ' . $this->usuario->nombre . ' ' . $this->usuario->apellido)
            ->line('Se ha registrado una nueva novedad en el sistema con la siguiente información:')
            ->line('ID de novedad: ' . $this->novedad->id_novedad)
            ->line('Tipo de novedad: ' . $tipoNovedadNombre)
            ->line('Categoría: ' . $this->novedad->categoria)
            ->line('Justificación: ' . $this->novedad->justificacion);

        if ($this->asistencia) {
            $mail->line('Fecha de asistencia: ' . $this->asistencia->fecha)
                ->line('Horario: ' . $this->asistencia->hinicio . ' - ' . $this->asistencia->hfin);
        }

        if ($fichaCodigo) {
            $mail->line('Ficha académica: ' . $fichaCodigo);
        }

        $mail->action(
            'Ver novedad en la plataforma',
            url('novedades/' . $this->novedad->id_novedad)
        );

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id_novedad' => $this->novedad->id_novedad,
            'id_usuario' => $this->usuario->id_usuario,
            'id_asistencia' => $this->asistencia ? $this->asistencia->id_asistencia : null,
            'id_tipo_novedad' => $this->novedad->id_tipo_novedad,
            'categoria' => $this->novedad->categoria,
        ];
    }
}
