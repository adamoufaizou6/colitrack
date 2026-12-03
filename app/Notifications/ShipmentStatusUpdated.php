<?php

namespace App\Notifications;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ShipmentStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public Shipment $shipment,
        public TrackingEvent $event,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = Shipment::$statuses[$this->event->status] ?? $this->event->status;

        return (new MailMessage)
            ->subject("Mise à jour de votre envoi {$this->shipment->tracking_number} — ColiTrack")
            ->greeting("Bonjour {$this->shipment->recipient_name},")
            ->line("Votre envoi a été mis à jour.")
            ->line("**N° de suivi :** {$this->shipment->tracking_number}")
            ->line("**Nouveau statut :** {$statusLabel}")
            ->line("**Lieu :** {$this->event->location}")
            ->when($this->event->description, fn ($mail) =>
                $mail->line("**Information :** {$this->event->description}")
            )
            ->action('Suivre mon envoi', url('/suivi/' . $this->shipment->tracking_number))
            ->line("Merci de faire confiance à **ColiTrack** pour vos transports.")
            ->salutation("L'équipe ColiTrack — Cotonou, Bénin");
    }
}
