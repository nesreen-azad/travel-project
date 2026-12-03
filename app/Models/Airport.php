<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    use HasUlids;

    public $incrementing = false;

    protected $keyType = 'string';

    //protected $guarded = ['id', 'updated_at', 'created_at'];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() == 'en' ? $this->name_en : $this->name_ar,
        );
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            $model->code = substr($model->name_en, 0, 3);

        });
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class);
    }
}
