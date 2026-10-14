<?php

namespace App\Notifications;

use App\Models\Desercione;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RutaDesercion extends Notification
{
    use Queueable;

    /**
     * @var Desercione
     */
    protected $desercion;

    /**
     * @var Usuario
     */
    protected $usuario;

    /**
     * @var Grupo|null
     */
    protected $ficha;

    /**
     * Create a new notification instance.
     */
    public function __construct(Desercione $desercion, Usuario $usuario, ?Grupo $ficha = null)
    {
        $this->desercion = $desercion;
        $this->usuario = $usuario;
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
        $nombreAprendiz = trim(($this->usuario->nombre ?? '') . ' ' . ($this->usuario->apellido ?? ''));
        $nombreAprendiz = $nombreAprendiz !== '' ? $nombreAprendiz : $this->usuario->id_usuario;

        $mail = (new MailMessage)
            ->subject('Ruta de deserción activada')
            ->greeting('Estimado(a) ' . $nombreAprendiz . ',')
            ->line('Le informamos que se ha activado una ruta de deserción a su nombre en el sistema **' . config('app.name', 'Aplica Pro') . '**.')
            ->line('**Detalles de la ruta de deserción:**')
            ->line('• **ID Ruta de deserción:** ' . $this->desercion->id_desercion)
            ->line('• **Aprendiz:** ' . $nombreAprendiz . ' (ID: ' . $this->usuario->id_usuario . ')');

        if ($this->ficha) {
            $mail->line('• **Ficha académica:** ' . $this->ficha->id_ficha_academica);
        }

        if (!empty($this->desercion->situacion_riesgo)) {
            $mail->line('• **Situación de riesgo:** ' . $this->desercion->situacion_riesgo);
        }

        if (!empty($this->desercion->causa_situacion_riesgo)) {
            $mail->line('• **Causa(s) de la situación de riesgo:** ' . $this->desercion->causa_situacion_riesgo);
        }

        $mail->line('Por favor, revise la información y tome las acciones necesarias según corresponda.')
            ->line('Si tiene alguna pregunta o necesita asistencia adicional, no dude en ponerse en contacto con el soporte del sistema.')
            ->action('Ver ruta de deserción en la plataforma', url('deserciones/' . $this->desercion->id_desercion))
            ->line('Gracias por su atención.')
            ->salutation('Aplica Pro - Sistema de Gestión Académica');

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
            'id_desercion' => $this->desercion->id_desercion,
            'id_usuario' => $this->usuario->id_usuario,
        ];
    }
}
