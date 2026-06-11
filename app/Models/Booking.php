<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'court_id',
        'booking_code',
        'customer_name',
        'customer_phone',
        'customer_email',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'payment_method',
        'payment_status',
        'team_name',
    ];

    /**
     * Get the court that was booked.
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}
