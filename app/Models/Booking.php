<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'name',
        'phone',
        'move_in_date',
        'duration',
        'payment_amount',
        'payment_method',
        'payment_bank',
        'payment_proof',
        'notes',
        'status',
    ];

    protected $casts = [
        'move_in_date' => 'date',
        'payment_amount' => 'decimal:2',
    ];

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'gopay' => 'GoPay',
            'dana' => 'DANA',
            'tunai' => 'Tunai',
            'bank' => $this->payment_bank
                ? 'Transfer Bank ('.strtoupper($this->payment_bank).')'
                : 'Transfer Bank',
            default => '-',
        };
    }

    public function getPaymentAccountNumberAttribute(): ?string
    {
        if ($this->payment_method !== 'bank') {
            return null;
        }

        return match ($this->payment_bank) {
            'mandiri' => '13400138324731',
            'bca' => '137324673274',
            'bri' => '73612376133',
            default => null,
        };
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }
}
