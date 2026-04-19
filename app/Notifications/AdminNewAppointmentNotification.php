<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewAppointmentNotification extends Notification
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
            'title' => 'Nouvelle Demande Client',
            'message' => 'Le client ' . $this->appointment->user->name . ' a sollicité une séance de ' . $this->appointment->service->name . ' pour le ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('d/m à H:i') . '.',
            'type' => 'info',
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Alerte Gestion - Nouvelle Demande Client')
            ->greeting('Bonjour Admin,')
            ->line('Une nouvelle demande d’admission dans le Cercle Privé L\'Obsidienne vient d’être enregistrée.')
            ->line('**Fiche Client :**')
            ->line('• **Nom :** ' . $this->appointment->user->name)
            ->line('• **Email :** ' . $this->appointment->user->email)
            ->line('**Détails de la séance :**')
            ->line('• **Soin :** ' . $this->appointment->service->name)
            ->line('• **Expert :** ' . ($this->appointment->coiffeur->name ?? 'À définir'))
            ->line('• **Date & Heure :** ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->translatedFormat('d F Y à H:i'))
            ->action('Gérer les Réservations', url('/admin/dashboard'))
            ->line('Veuillez valider cette demande dans les plus brefs délais.');
    }
}
