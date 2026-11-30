<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasUlids;
    protected $table='locatoins';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'lang',
        'lat',
    ];

    public function airports(): HasMany
    {
        return $this->hasMany(Airport::class);
    }
}
