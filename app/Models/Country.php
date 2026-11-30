<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasUlids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name_en',
        'name_ar',
        'nationality_en',
        'nationality_ar',

    ];
    public $timestamps = false;

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () =>app()->getLocale()==='en'?$this->name_en:$this->name_ar,
        );
    }
    protected function nationality(): Attribute
    {
        return Attribute::make(
            get: fn () =>app()->getLocale()==='en'?$this->nationality_en:$this->nationality_ar,
        );
    }



    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(Passenger::class, 'nationality_id');
    }
}
