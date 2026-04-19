<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class CustomNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $data;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $mailMessage = new MailMessage();

        // Personnaliser le sujet selon le type
        switch ($this->data['type']) {
            case 'success':
                $mailMessage->subject('Bonne nouvelle de BarberBook !');
                break;
            case 'warning':
                $mailMessage->subject('Information importante - BarberBook');
                break;
            case 'info':
            default:
                $mailMessage->subject('Nouvelle information - BarberBook');
                break;
        }

        return $mailMessage
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line($this->data['title'])
            ->line($this->data['message'])
            ->action('Voir mes rendez-vous', route('dashboard'))
            ->line('Merci de faire confiance à BarberBook pour vos soins capillaires.')
            ->salutation('L\'équipe BarberBook');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'title' => $this->data['title'],
            'message' => $this->data['message'],
            'type' => $this->data['type'],
            'created_at' => now(),
        ];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable): DatabaseMessage
    {
        return new DatabaseMessage([
            'title' => $this->data['title'],
            'message' => $this->data['message'],
            'type' => $this->data['type'],
        ]);
    }
}
