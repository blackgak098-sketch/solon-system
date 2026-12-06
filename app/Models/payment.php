<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
    protected $fillable = [
        'booking_id',
        'amount',
        'payment_method',
        'status',
        'payment_time',
        'notes',
    ];
    protected $casts = [
        'payment_time' => 'datetime',
    ];
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    use HasFactory;
}
