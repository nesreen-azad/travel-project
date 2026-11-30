<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Airline_meal extends Model
{
    protected $table = 'airline_meals';

    use HasUlids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'content',
        'airline_id',
        'amount',
        'price',
    ];

    public $casts = [
        'amount' => 'integer',
    ];

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class);

    }

    public function tickets(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
