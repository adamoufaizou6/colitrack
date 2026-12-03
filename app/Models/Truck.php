<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Truck extends Model
{
    protected $fillable = ['plate_number', 'model', 'capacity', 'status', 'notes'];

    public static array $statuses = [
        'disponible'      => 'Disponible',
        'en_mission'      => 'En mission',
        'en_maintenance'  => 'En maintenance',
    ];

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
