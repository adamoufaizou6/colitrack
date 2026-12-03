<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Shipment;
use App\Models\Truck;
use Illuminate\Database\Seeder;

class FleetSeeder extends Seeder
{
    public function run(): void
    {
        $trucks = [
            ['plate_number' => 'BJ-4712-RB', 'model' => 'Mercedes Actros 2545',  'capacity' => '25 tonnes',  'status' => 'en_mission'],
            ['plate_number' => 'BJ-3301-KA', 'model' => 'MAN TGX 26.440',         'capacity' => '22 tonnes',  'status' => 'disponible'],
            ['plate_number' => 'BJ-5589-LC', 'model' => 'Volvo FH 460',            'capacity' => '20 tonnes',  'status' => 'disponible'],
            ['plate_number' => 'BJ-1123-SD', 'model' => 'DAF XF 530',              'capacity' => '28 tonnes',  'status' => 'en_mission'],
            ['plate_number' => 'BJ-7744-ME', 'model' => 'Renault T480',            'capacity' => '18 tonnes',  'status' => 'en_maintenance'],
        ];

        $drivers = [
            ['name' => 'Koffi Agossou',       'phone' => '+22997451230', 'license_number' => 'BJ-PC-0012', 'status' => 'en_mission'],
            ['name' => 'Moussa Idrissou',      'phone' => '+22996321450', 'license_number' => 'BJ-PC-0034', 'status' => 'disponible'],
            ['name' => 'Sébastien Dossou',     'phone' => '+22997654321', 'license_number' => 'BJ-PC-0056', 'status' => 'en_mission'],
            ['name' => 'Ibrahim Orou-Sera',    'phone' => '+22997110022', 'license_number' => 'BJ-PC-0078', 'status' => 'disponible'],
            ['name' => 'Jean-Baptiste Houenou','phone' => '+22996987654', 'license_number' => 'BJ-PC-0091', 'status' => 'conge'],
        ];

        foreach ($trucks as $data) {
            Truck::create($data);
        }

        foreach ($drivers as $data) {
            Driver::create($data);
        }

        // Affecter camion + chauffeur aux expéditions en cours
        $truck1  = Truck::where('plate_number', 'BJ-4712-RB')->first();
        $truck2  = Truck::where('plate_number', 'BJ-1123-SD')->first();
        $driver1 = Driver::where('name', 'Koffi Agossou')->first();
        $driver2 = Driver::where('name', 'Sébastien Dossou')->first();

        Shipment::where('tracking_number', 'CTK-CNT-00101')->update([
            'truck_id'              => $truck1?->id,
            'driver_id'             => $driver1?->id,
            'expected_arrival_date' => now()->addDays(2)->toDateString(),
        ]);

        Shipment::where('tracking_number', 'CTK-CLS-00312')->update([
            'truck_id'              => $truck2?->id,
            'driver_id'             => $driver2?->id,
            'expected_arrival_date' => now()->addDays(3)->toDateString(),
        ]);
    }
}
