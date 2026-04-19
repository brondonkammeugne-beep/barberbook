<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentReminder extends Notification
{
    use Queueable;

    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Rappel de votre Séance - BarberBook')
            ->greeting('Bonjour ' . $this->appointment->user->name . ',')
            ->line('Nous avons le plaisir de vous rappeler votre séance de soin prévue prochainement.')
            ->line('**Détails de votre session :**')
            ->line('• **Soin :** ' . $this->appointment->service->name)
            ->line('• **Expert :** ' . ($this->appointment->coiffeur->name ?? 'Maître de Séance'))
            ->line('• **Heure :** ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('H:i'))
            ->action('Gérer ma Réservation', url('/dashboard'))
            ->line('Nous avons hâte de vous accueillir dans notre Cercle Privé.');
    }
}



    