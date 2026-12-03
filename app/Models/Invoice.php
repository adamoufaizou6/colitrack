<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number', 'subscription_id', 'client_name', 'client_email',
        'client_phone', 'description', 'amount', 'status', 'issued_at', 'due_date',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'due_date'  => 'date',
    ];

    public static array $statuses = [
        'en_attente' => 'En attente',
        'payee'      => 'Payée',
        'annulee'    => 'Annulée',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public static function generateNumber(): string
    {
        $year = now()->year;
        $last = static::whereYear('created_at', $year)->count() + 1;
        return 'CTK-INV-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function getAmountFormattedAttribute(): string
    {
        return number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }
}
