<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourierPackage extends Model
{
    use HasFactory;

    public const STATUSES = [
        'booking',
        'picked_up',
        'in_transit',
        'out_for_delivery',
        'delivered',
        'exception',
    ];

    protected $fillable = [
        'tracking_number',
        'customer_id',
        'delivery_agent_id',
        'recipient_name',
        'recipient_phone',
        'pickup_address',
        'delivery_address',
        'package_weight',
        'service_type',
        'fee',
        'status',
        'expected_delivery_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'package_weight' => 'decimal:2',
            'fee' => 'decimal:2',
            'expected_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliveryAgent(): BelongsTo
    {
        return $this->belongsTo(DeliveryAgent::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class);
    }
}
