<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_whatsapp',
        'service_id',
        'booking_date',
        'booking_time'
    ];

    /**
     * Casting format data agar lebih mudah dikelola
     */
    protected $casts = [
        'booking_date' => 'date:Y-m-d',
    ];

    /**
     * Relasi ke model Service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
