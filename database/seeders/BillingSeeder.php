<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class BillingSeeder extends Seeder
{
    public function run(): void
    {
        $subscriptions = [
            [
                'client_name'  => 'Commerce Général Alassane',
                'client_email' => 'alassane@commerce-gal.bj',
                'client_phone' => '+22997654321',
                'plan'         => 'standard',
                'price'        => 25000,
                'start_date'   => now()->startOfMonth(),
                'end_date'     => now()->endOfMonth(),
                'status'       => 'active',
            ],
            [
                'client_name'  => 'BTP Savè Construction',
                'client_email' => 'info@btp-save.bj',
                'client_phone' => '+22995544332',
                'plan'         => 'premium',
                'price'        => 50000,
                'start_date'   => now()->startOfMonth(),
                'end_date'     => now()->addMonths(3)->endOfMonth(),
                'status'       => 'active',
            ],
            [
                'client_name'  => 'Garage Central Malanville',
                'client_email' => 'garage.malanville@gmail.com',
                'client_phone' => '+22996543210',
                'plan'         => 'essentiel',
                'price'        => 10000,
                'start_date'   => now()->subMonth()->startOfMonth(),
                'end_date'     => now()->subMonth()->endOfMonth(),
                'status'       => 'expire',
            ],
        ];

        foreach ($subscriptions as $data) {
            $sub = Subscription::create($data);

            // Générer une facture pour chaque abonnement
            Invoice::create([
                'invoice_number'  => Invoice::generateNumber(),
                'subscription_id' => $sub->id,
                'client_name'     => $sub->client_name,
                'client_email'    => $sub->client_email,
                'client_phone'    => $sub->client_phone,
                'description'     => 'Abonnement ' . \App\Models\Subscription::$plans[$sub->plan]
                    . ' — ' . $sub->start_date->format('F Y'),
                'amount'          => $sub->price,
                'status'          => $sub->status === 'expire' ? 'payee' : 'en_attente',
                'issued_at'       => $sub->start_date,
                'due_date'        => $sub->start_date->addDays(15),
            ]);
        }
    }
}
