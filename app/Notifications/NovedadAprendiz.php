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
        $tipoNovedadNombre = $this->tipoNovedad ? $this->tipoNovedad->nombre : ($this->novedad->tiponovedade ? $this->novedad->tiponovedade->nombre : 'Novedad #' . $this->novedad->id_tipo_novedad);
        $fichaCodigo = $this->ficha
            ? $this->ficha->id_ficha_academica
            : ($this->asistencia ? $this->asistencia->id_ficha_academica : null);

        $categorias = [
            'E' => 'Excusa (E)',
            'F' => 'Falta (F)',
            'R' => 'Retraso (R)',
            'O' => 'Observación (O)',
        ];
        $categoriaTexto = $categorias[$this->novedad->categoria] ?? $this->novedad->categoria;
        $nombreAprendiz = trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? ''));

        $mail = (new MailMessage)
            ->subject('Notificación de Novedad: ' . $tipoNovedadNombre)
            ->greeting('Estimado(a) ' . ($nombreAprendiz !== '' ? $nombreAprendiz : 'Aprendiz') . ',')
            ->line('Le informamos que se ha registrado una nueva novedad a su nombre en el sistema **' . config('app.name', 'Aplica Pro') . '**.')
            ->line('**Detalles de la novedad:**')
            ->line('• **ID Novedad:** ' . $this->novedad->id_novedad)
            ->line('• **Tipo de novedad:** ' . $tipoNovedadNombre)
            ->line('• **Categoría:** ' . $categoriaTexto)
            ->line('• **Justificación / Motivo:** ' . $this->novedad->justificacion);

        if ($this->asistencia) {
            $mail->line('• **Fecha de asistencia:** ' . $this->asistencia->fecha)
                ->line('• **Horario:** ' . $this->asistencia->hinicio . ' - ' . $this->asistencia->hfin);
        }

        if ($fichaCodigo) {
            $mail->line('• **Ficha académica:** ' . $fichaCodigo);
        }
        $mail->line('Por favor, revise la información y tome las acciones necesarias según corresponda.')
            ->line('Si tiene alguna pregunta o necesita asistencia adicional, no dude en ponerse en contacto con el soporte del sistema.')
            ->line('Gracias por su atención.')
            ->line('Aplica Pro - Sistema de Gestión Académica');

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
