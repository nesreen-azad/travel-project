<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class UserPermission extends Pivot
{
    use HasUlids;
    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function permission():BelongsTo{
        return $this->belongsTo(Permission::class);
    }
}
