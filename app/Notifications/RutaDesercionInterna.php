<?php

namespace App\Notifications;

use App\Models\Desercione;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RutaDesercionInterna extends Notification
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

        $correoAprendiz = trim((string) ($this->usuario->correo ?? ''));
        $tieneCorreoValido = (bool) filter_var($correoAprendiz, FILTER_VALIDATE_EMAIL);

        $asunto = $tieneCorreoValido
            ? 'Copia Ruta de Deserción - Aprendiz: ' . $nombreAprendiz
            : '[ALERTA: Sin Correo] Ruta de Deserción - Aprendiz: ' . $nombreAprendiz;

        $mail = (new MailMessage)
            ->subject($asunto)
            ->greeting('Hola Coordinación y personal encargado,')
            ->line('Se ha activado una nueva ruta de deserción en el sistema **' . config('app.name', 'Aplica Pro') . '** con la siguiente información:');

        if (!$tieneCorreoValido) {
            $mail->line('⚠️ **IMPORTANTE:** El aprendiz **' . $nombreAprendiz . '** (Documento/ID: ' . $this->usuario->id_usuario . ') **NO tiene un correo electrónico válido registrado**, por lo que **NO recibió la notificación** por correo.');
        } else {
            $mail->line('ℹ️ **Notificación al aprendiz:** Correo enviado exitosamente a `' . $correoAprendiz . '`.');
        }

        $mail->line('---')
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

        if (!empty($this->desercion->escala_caso)) {
            $mail->line('• **¿Escaló el caso?:** ' . ($this->desercion->escala_caso === 'S' ? 'Sí' : 'No'));
        }

        if (!empty($this->desercion->persona_recibe_caso)) {
            $mail->line('• **¿A quién lo escaló?:** ' . $this->desercion->persona_recibe_caso);
        }

        $mail->action('Ver ruta de deserción en la plataforma', url('deserciones/' . $this->desercion->id_desercion))
            ->salutation('Sistema de Gestión - ' . config('app.name', 'Aplica Pro'));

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
