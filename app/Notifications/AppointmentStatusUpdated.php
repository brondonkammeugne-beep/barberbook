<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusUpdated extends Notification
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
        $statusLabel = [
            'confirmed' => 'Confirmé',
            'cancelled' => 'Annulé',
            'completed' => 'Terminé',
        ][$this->appointment->status] ?? $this->appointment->status;

        return [
            'appointment_id' => $this->appointment->id,
            'title' => 'Rendez-vous ' . ucfirst($statusLabel),
            'message' => 'L\'état de votre séance du ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('d/m à H:i') . ' a été mis à jour : ' . $statusLabel . '.',
            'type' => $this->appointment->status === 'cancelled' ? 'warning' : 'success',
        ];
    }

    public function toMail($notifiable)
    {
        $statusMessage = '';
        $subject = '';

        if ($this->appointment->status === 'confirmed') {
            $subject = 'Confirmation - Votre Séance Privée';
            $statusMessage = 'Nous avons le plaisir de vous informer que votre séance a été **confirmée** par votre expert.';
        } elseif ($this->appointment->status === 'cancelled') {
            $subject = 'Mise à jour - Votre Séance L\'Obsidienne';
            $statusMessage = 'Un changement de planning nous contraint à **annuler** votre séance. Nous vous prions de nous excuser pour ce contretemps.';
        } elseif ($this->appointment->status === 'completed') {
            $subject = 'Une Expérience d’Exception ?';
            $statusMessage = 'Nous espérons que votre soin vous a apporté entière satisfaction. Merci pour votre visite dans notre Cercle Privé.';
        }

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Bonjour ' . $this->appointment->user->name . ',')
            ->line($statusMessage)
            ->line('**Rappel du rendez-vous :**')
            ->line('• **Soin :** ' . $this->appointment->service->name)
            ->line('• **Expert :** ' . ($this->appointment->coiffeur->name ?? 'Prévu'))
            ->line('• **Date & Heure :** ' . \Carbon\Carbon::parse($this->appointment->appointment_time)->translatedFormat('d F Y à H:i'))
            ->action('Voir Détails Réservation', url('/dashboard'))
            ->line('Au plaisir de vous revoir chez L\'Obsidienne.');
    }
}
