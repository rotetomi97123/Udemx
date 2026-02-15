<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'car_id',
        'start_date',
        'end_date',
        'name',
        'email',
        'address',
        'phone',
        'days',
        'total_price',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
