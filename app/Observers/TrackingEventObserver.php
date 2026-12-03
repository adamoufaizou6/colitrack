<?php

namespace App\Observers;

use App\Models\TrackingEvent;
use App\Notifications\ShipmentStatusUpdated;
use Illuminate\Support\Facades\Notification;

class TrackingEventObserver
{
    public function created(TrackingEvent $trackingEvent): void
    {
        $shipment = $trackingEvent->shipment;

        // Mettre à jour le statut courant de l'expédition
        $shipment->update(['current_status' => $trackingEvent->status]);

        // Envoyer l'email si le destinataire a un email
        $email = $shipment->recipient_phone
            ? null  // On préfère l'email de l'expédition si disponible
            : null;

        // Chercher l'email via l'abonnement client
        $recipientEmail = $this->findRecipientEmail($shipment);

        if ($recipientEmail) {
            Notification::route('mail', $recipientEmail)
                ->notify(new ShipmentStatusUpdated($shipment, $trackingEvent));
        }
    }

    private function findRecipientEmail(\App\Models\Shipment $shipment): ?string
    {
        // Chercher un abonnement actif correspondant au destinataire
        $subscription = \App\Models\Subscription::where('client_name', 'like', '%' . $shipment->recipient_name . '%')
            ->where('status', 'active')
            ->whereNotNull('client_email')
            ->first();

        return $subscription?->client_email;
    }
}
