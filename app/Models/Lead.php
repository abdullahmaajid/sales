<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone_number', 'email', 'address',
        'car_variant_id', 'tenor', 'dp_amount', 
        'request_home_visit', 'message', 'status'
    ];

    protected $casts = [
        'request_home_visit' => 'boolean',
        'tenor' => 'integer',
        'dp_amount' => 'integer',
    ];

    public function carVariant(): BelongsTo
    {
        return $this->belongsTo(CarVariant::class);
    }
}
