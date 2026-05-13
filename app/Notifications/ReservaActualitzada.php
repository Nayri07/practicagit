<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Reserva;

class ReservaActualitzada extends Notification
{
    use Queueable;

    protected $reserva;
    protected $accio;

    /**
     * Create a new notification instance.
     *
     * @param Reserva $reserva
     * @param string $accio ('creada', 'confirmada', 'cancel·lada')
     */
    public function __construct(Reserva $reserva, string $accio)
    {
        $this->reserva = $reserva;
        $this->accio = $accio;
    }

    /**
     * Get the notification's delivery channels.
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
        $ruta = $this->reserva->ruta;
        $places = $this->reserva->places_reservades;
        $estat = $this->reserva->estat;

        $msg = new MailMessage;

        switch($this->accio) {
            case 'creada':
                $msg->subject("Nova reserva a la teva ruta")
                    ->line("S'ha creat una reserva per la ruta: {$ruta->origin} → {$ruta->destination} ({$ruta->date_time}).")
                    ->line("Places reservades: {$places}.")
                    ->line("Estat: {$estat}.");
                break;

            case 'confirmada':
                $msg->subject("Reserva confirmada")
                    ->line("La teva reserva per la ruta: {$ruta->origin} → {$ruta->destination} ({$ruta->date_time}) ha estat confirmada.")
                    ->line("Places reservades: {$places}.")
                    ->line("Gràcies per utilitzar CarShare!");
                break;

            case 'cancel-lada':
                $msg->subject("Reserva cancel·lada")
                    ->line("La reserva per la ruta: {$ruta->origin} → {$ruta->destination} ({$ruta->date_time}) ha estat cancel·lada.")
                    ->line("Places que es tornaran disponibles: {$places}.");
                break;
        }

        return $msg;
    }
}
