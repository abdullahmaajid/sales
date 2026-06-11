<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingService extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name', 'phone_number', 'email', 'address',
        'vehicle_type', 'police_number', 'mileage',
        'complaint', 'booking_date', 'status'
    ];

    protected $casts = [
        'booking_date' => 'datetime',
        'mileage' => 'integer',
    ];
}
