<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'description',
    ];

    /**
     * Get the courts for the venue.
     */
    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }
}
