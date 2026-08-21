<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RutaDesercion extends Notification
{
    use Queueable;
    protected $aprendiz;
    protected $ficha;
    protected $desercion;

    /**
     * Create a new notification instance.
     */
    public function __construct($aprendiz, $ficha, $desercion)
    {
        $this->aprendiz = $aprendiz;
        $this->ficha = $ficha;
        $this->desercion = $desercion;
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
        return (new MailMessage)
                    ->subject('Nueva ruta de desercion')
                    ->greeting('Nueva ruta de desercion')
                    ->line('Se acaba de activar la ruta de desercion para el aprendiz '. $this->aprendiz .' de la ficha '. $this->ficha .'.')
                    ->action('Ver ruta de desercion', url('deserciones/'. $this->desercion));
                    // ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
