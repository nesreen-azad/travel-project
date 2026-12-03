<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Override;

class Passenger extends Model
{
    use HasUlids;
    use Notifiable;

    public $incrementing = false;

    protected $keyType = 'string';

    //protected $guarded = ['id', 'updated_at', 'created_at'];

    protected $casts = [
        'birth_date' => 'date',
        'pasport_expired' => 'date',
    ];

    protected $perPage = 10;

    #[Override]
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', $value)->firstOrFail();
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                $attributes['first_name'] = strip_tags(trim($this->first_name));
                $attributes['last_name'] = strip_tags(trim($this->last_name));

                return "{$attributes['first_name']} {$attributes['last_name']}";
            },
        );
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
