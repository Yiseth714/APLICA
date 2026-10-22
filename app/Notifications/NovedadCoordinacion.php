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

class NovedadCoordinacion extends Notification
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

        $correoAprendiz = trim((string) ($this->usuario->correo ?? ''));
        $nombreAprendiz = trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? ''));
        $tieneCorreoValido = filter_var($correoAprendiz, FILTER_VALIDATE_EMAIL);

        $categorias = [
            'E' => 'Excusa (E)',
            'F' => 'Falta (F)',
            'R' => 'Retraso (R)',
            'O' => 'Observación (O)',
        ];
        $categoriaTexto = $categorias[$this->novedad->categoria] ?? $this->novedad->categoria;

        $asunto = $tieneCorreoValido
            ? 'Copia de Novedad: ' . $tipoNovedadNombre . ' - Aprendiz: ' . ($nombreAprendiz !== '' ? $nombreAprendiz : $this->usuario->id_usuario)
            : '[ALERTA: Sin Correo] Novedad: ' . $tipoNovedadNombre . ' - Aprendiz: ' . ($nombreAprendiz !== '' ? $nombreAprendiz : $this->usuario->id_usuario);

        $mail = (new MailMessage)
            ->subject($asunto)
            ->greeting($this->saludo())
            ->line('Se ha registrado una nueva novedad en el sistema **' . config('app.name', 'Aplica Pro') . '** con la siguiente información:');

        if (!$tieneCorreoValido) {
            $mail->line('⚠️ **IMPORTANTE:** El aprendiz **' . ($nombreAprendiz !== '' ? $nombreAprendiz : $this->usuario->id_usuario) . '** (Documento/ID: ' . $this->usuario->id_usuario . ') **NO tiene un correo electrónico válido registrado**, por lo que **NO recibió la notificación** por correo.');
        } else {
            $mail->line('ℹ️ **Notificación al aprendiz:** Correo enviado exitosamente a `' . $correoAprendiz . '`.');
        }

        $mail->line('---')
            ->line('**Detalles de la novedad:**')
            ->line('• **ID Novedad:** ' . $this->novedad->id_novedad)
            ->line('• **Aprendiz:** ' . ($nombreAprendiz !== '' ? $nombreAprendiz : 'No registrado') . ' (ID: ' . $this->usuario->id_usuario . ')')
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

        $mail->action(
            'Ver novedad en la plataforma',
            url('novedades/' . $this->novedad->id_novedad)
        )
        ->salutation('Sistema de Gestión - ' . config('app.name', 'Aplica Pro'));

        return $mail;
    }

    /**
     * Saludo con el que se inicia el correo. Puede ser sobrescrito por las
     * subclases que envían la copia a un destinatario distinto.
     */
    protected function saludo(): string
    {
        return 'Hola Coordinación,';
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