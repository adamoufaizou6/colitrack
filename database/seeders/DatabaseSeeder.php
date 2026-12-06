<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (User::where('email', 'admin@colitrack.bj')->exists()) {
            return;
        }

        User::factory()->create([
            'name'     => 'Admin Atral',
            'email'    => 'admin@colitrack.bj',
            'password' => Hash::make('ColiTrack2024!'),
        ]);

        $this->call(ShipmentSeeder::class);
        $this->call(FleetSeeder::class);
        $this->call(BillingSeeder::class);
    }
}
