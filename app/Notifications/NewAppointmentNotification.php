<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification
{
    use Queueable;

    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toArray($notifiable)
    {
        return [
            'appointment_id' => $this->appointment->id,
            'title' => 'Réservation enregistrée',
            'message' => 'Votre demande de soin (' . $this->appointment->service->name . ') pour le ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('d/m à H:i') . ' a bien été reçue.',
            'type' => 'info',
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Demande Confirmée - Votre Session L\'Obsidienne')
            ->greeting('Bonjour ' . $this->appointment->user->name . ',')
            ->line('Nous avons le plaisir de vous confirmer que votre demande de soin a bien été enregistrée dans notre Cercle Privé.')
            ->line('**Détails de votre session :**')
            ->line('• **Soin :** ' . $this->appointment->service->name)
            ->line('• **Expert :** ' . ($this->appointment->coiffeur->name ?? 'Prévu'))
            ->line('• **Date & Heure :** ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->translatedFormat('d F Y à H:i'))
            ->action('Gérer ma Réservation', url('/dashboard'))
            ->line('Votre séance est actuellement en cours de validation par notre équipe.')
            ->line('Merci de nous accorder votre confiance pour votre mise en beauté.');
    }
}
