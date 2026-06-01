<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'zone',
        'status',
    ];

    public function packages(): HasMany
    {
        return $this->hasMany(CourierPackage::class);
    }
}
