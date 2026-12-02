<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Override;

class Ticket extends Model
{
    use HasUlids,Notifiable;
    use SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'pnr',
        'passenger_id',
        'flight_id',
        'meal_id',
        'seat_number',
        'weight_id',
        'extra_weight',
        'price',
        'notes',
    ];

    protected $perPage = 10;

    #[Override]
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id',$value)->firstOrFail();
    }
    public function passenger(): BelongsTo
    {
        return $this->belongsTo(Passenger::class);
    }

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function meal(): BelongsTo
    {
        return $this->belongsTo(Airline_meal::class);
    }

    public function seate_number(): BelongsTo
    {
        return $this->belongsTo(Plane_seat::class);
    }

    public function weight(): BelongsTo
    {
        return $this->belongsTo(Flight_weight::class);
    }
}
