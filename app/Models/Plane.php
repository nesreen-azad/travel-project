<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plane extends Model
{
    use HasUlids;

    public $incrementing = false;

    protected $keyType = 'string';

    //protected $guarded = ['id', 'updated_at', 'created_at'];

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);
    }

    public function plane_seats(): HasMany
    {
        return $this->hasMany(Plane_seat::class);
    }

    public function fights(): HasMany
    {
        return $this->hasMany(Flight::class);
    }
}
