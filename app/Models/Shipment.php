<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'tracking_number',
        'type',
        'description',
        'shipper_name',
        'shipper_phone',
        'recipient_name',
        'recipient_phone',
        'origin',
        'destination',
        'current_status',
        'notes',
        'truck_id',
        'driver_id',
        'expected_arrival_date',
    ];

    protected $casts = [
        'expected_arrival_date' => 'date',
    ];

    public static array $statuses = [
        'prepare'  => 'En préparation',
        'charge'   => 'Chargé',
        'en_route' => 'En route',
        'arrive'   => 'Arrivé',
        'livre'    => 'Livré',
    ];

    public static array $types = [
        'colis'     => 'Colis',
        'conteneur' => 'Conteneur',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('happened_at', 'desc');
    }

    public function truck(): BelongsTo
    {
        return $this->belongsTo(Truck::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->current_status] ?? $this->current_status;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::$types[$this->type] ?? $this->type;
    }

    public function getIsLateAttribute(): bool
    {
        if (in_array($this->current_status, ['livre', 'arrive'])) {
            return false;
        }
        if ($this->expected_arrival_date && $this->expected_arrival_date->isPast()) {
            return true;
        }
        return false;
    }

    protected static function booted(): void
    {
        static::creating(function (Shipment $shipment) {
            if (empty($shipment->tracking_number)) {
                $shipment->tracking_number = static::generateTrackingNumber($shipment->type);
            }
        });
    }

    public static function generateTrackingNumber(string $type): string
    {
        $prefix = $type === 'conteneur' ? 'CTK-CNT' : 'CTK-CLS';
        $number = str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        return $prefix . '-' . $number;
    }
}
