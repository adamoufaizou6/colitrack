<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'client_name', 'client_email', 'client_phone',
        'plan', 'price', 'start_date', 'end_date', 'status', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public static array $plans = [
        'essentiel' => 'Essentiel',
        'standard'  => 'Standard',
        'premium'   => 'Premium',
    ];

    public static array $planPrices = [
        'essentiel' => 10000,
        'standard'  => 25000,
        'premium'   => 50000,
    ];

    public static array $statuses = [
        'active'  => 'Actif',
        'expire'  => 'Expiré',
        'annule'  => 'Annulé',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && $this->end_date->isFuture();
    }
}
