<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'service_id',
        'booking_time',
        'end_time',
        'status',
        'notes',
    ];
    protected $casts = [
        'booking_time' => 'datetime',
        'end_time' => 'datetime',
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
