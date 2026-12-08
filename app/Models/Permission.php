<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasUlids;

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected function display(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'en' ? $this->display_en : $this->display_ar,
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'en' ? $this->description_en : $this->description_ar,
        );
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
