<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plane_seat extends Model
{
    use HasUlids;

    protected $table = 'plane_seats';

    public $incrementing = false;

    protected $keyType = 'string';

    //protected $guarded = ['id', 'updated_at', 'created_at'];

    public function plane(): BelongsTo
    {
        return $this->belongsTo(Plane::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
