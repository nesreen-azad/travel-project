<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Flight extends Model
{
    use HasUlids;
    use Notifiable;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'plane_id',
        'from_airport',
        'to_airport',
        'flight_date',
        'duration',
        'arrivel',
        'exrta_weight',
    ];

    protected $casts = [
        'flight_date' => 'datetime:Y-m-d H:i:s',
        'arrivel' => 'datetime:Y-m-d H:i:s',
        'duration' => 'string',
        'exrta_weight' => 'decimal:2',
    ];

    public function scopeAvailibleFlight(Builder $query): Builder
    {
        return $query->where('flight_date', '>', now());

    }

    public function plane(): BelongsTo
    {
        return $this->belongsTo(Plane::class);
    }

    public function airport(): BelongsTo
    {
        return $this->belongsTo(Airport::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
