<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;

class TrackingController extends Controller
{
    public function show(string $trackingNumber): JsonResponse
    {
        $shipment = Shipment::with(['events'])
            ->where('tracking_number', strtoupper($trackingNumber))
            ->first();

        if (!$shipment) {
            return response()->json([
                'found' => false,
                'message' => 'Numéro de suivi introuvable.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'shipment' => [
                'id'               => $shipment->id,
                'tracking_number'  => $shipment->tracking_number,
                'type'             => $shipment->type,
                'type_label'       => $shipment->type_label,
                'description'      => $shipment->description,
                'recipient_name'   => $shipment->recipient_name,
                'origin'           => $shipment->origin,
                'destination'      => $shipment->destination,
                'current_status'   => $shipment->current_status,
                'status_label'     => $shipment->status_label,
                'created_at'       => $shipment->created_at->toIso8601String(),
            ],
            'events' => $shipment->events->map(fn ($e) => [
                'id'          => $e->id,
                'status'      => $e->status,
                'status_label' => $e->status_label,
                'location'    => $e->location,
                'description' => $e->description,
                'happened_at' => $e->happened_at->toIso8601String(),
            ]),
        ]);
    }
}
