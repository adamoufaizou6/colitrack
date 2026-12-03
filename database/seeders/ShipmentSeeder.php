<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $shipments = [
            [
                'tracking_number' => 'CTK-CNT-00101',
                'type'            => 'conteneur',
                'description'     => 'Produits alimentaires (riz, farine, huile)',
                'shipper_name'    => 'SOBEMAP Cotonou',
                'shipper_phone'   => '+22921302040',
                'recipient_name'  => 'Commerce Général Alassane',
                'recipient_phone' => '+22997654321',
                'origin'          => 'Port de Cotonou',
                'destination'     => 'Parakou',
                'current_status'  => 'en_route',
                'events' => [
                    ['status' => 'prepare', 'location' => 'Port de Cotonou', 'description' => 'Conteneur réceptionné et enregistré', 'happened_at' => now()->subDays(5)],
                    ['status' => 'charge',  'location' => 'Terminal à conteneurs – Cotonou', 'description' => 'Chargement sur camion plateau ATR-07', 'happened_at' => now()->subDays(4)],
                    ['status' => 'en_route','location' => 'Bohicon', 'description' => 'En transit – contrôle douanier effectué', 'happened_at' => now()->subDays(2)],
                ],
            ],
            [
                'tracking_number' => 'CTK-CLS-00245',
                'type'            => 'colis',
                'description'     => 'Pièces détachées automobiles',
                'shipper_name'    => 'Auto Pièces SA – Cotonou',
                'shipper_phone'   => '+22921456789',
                'recipient_name'  => 'Garage Central Malanville',
                'recipient_phone' => '+22996543210',
                'origin'          => 'Cotonou',
                'destination'     => 'Malanville',
                'current_status'  => 'livre',
                'events' => [
                    ['status' => 'prepare', 'location' => 'Dépôt Cotonou – Akpakpa', 'description' => 'Colis emballé et prêt à l\'expédition', 'happened_at' => now()->subDays(10)],
                    ['status' => 'charge',  'location' => 'Dépôt Cotonou – Akpakpa', 'description' => 'Chargé sur camion ATR-03', 'happened_at' => now()->subDays(9)],
                    ['status' => 'en_route','location' => 'Parakou', 'description' => 'Escale à Parakou pour relais chauffeur', 'happened_at' => now()->subDays(7)],
                    ['status' => 'arrive',  'location' => 'Malanville', 'description' => 'Arrivé au dépôt relais de Malanville', 'happened_at' => now()->subDays(6)],
                    ['status' => 'livre',   'location' => 'Garage Central Malanville', 'description' => 'Livré et signé par M. Ibrahim Moussa', 'happened_at' => now()->subDays(5)],
                ],
            ],
            [
                'tracking_number' => 'CTK-CLS-00312',
                'type'            => 'colis',
                'description'     => 'Équipements scolaires (manuels, fournitures)',
                'shipper_name'    => 'Librairie Nationale du Bénin',
                'shipper_phone'   => '+22921313131',
                'recipient_name'  => 'CEG Natitingou',
                'recipient_phone' => '+22997110022',
                'origin'          => 'Cotonou',
                'destination'     => 'Natitingou',
                'current_status'  => 'charge',
                'events' => [
                    ['status' => 'prepare', 'location' => 'Dépôt Cotonou – Zogbadjè', 'description' => 'Colis enregistré et vérifié', 'happened_at' => now()->subDays(1)],
                    ['status' => 'charge',  'location' => 'Dépôt Cotonou – Zogbadjè', 'description' => 'Chargé sur camion ATR-11, départ prévu demain', 'happened_at' => now()->subHours(3)],
                ],
            ],
            [
                'tracking_number' => 'CTK-CNT-00089',
                'type'            => 'conteneur',
                'description'     => 'Matériaux de construction (ciment, fer à béton)',
                'shipper_name'    => 'CIMBENIN – Port de Cotonou',
                'shipper_phone'   => '+22921222333',
                'recipient_name'  => 'BTP Savè Construction',
                'recipient_phone' => '+22995544332',
                'origin'          => 'Port de Cotonou',
                'destination'     => 'Savè',
                'current_status'  => 'arrive',
                'events' => [
                    ['status' => 'prepare', 'location' => 'Port de Cotonou', 'description' => 'Dédouanement effectué', 'happened_at' => now()->subDays(8)],
                    ['status' => 'charge',  'location' => 'Terminal à conteneurs – Cotonou', 'description' => 'Conteneur 20 pieds chargé', 'happened_at' => now()->subDays(7)],
                    ['status' => 'en_route','location' => 'Dassa-Zoumè', 'description' => 'En route via la RN2', 'happened_at' => now()->subDays(5)],
                    ['status' => 'arrive',  'location' => 'Savè', 'description' => 'Arrivé au chantier BTP Savè', 'happened_at' => now()->subDays(3)],
                ],
            ],
        ];

        foreach ($shipments as $data) {
            $events = $data['events'];
            unset($data['events']);

            $shipment = Shipment::create($data);

            foreach ($events as $event) {
                TrackingEvent::create(array_merge($event, [
                    'shipment_id' => $shipment->id,
                ]));
            }
        }
    }
}
