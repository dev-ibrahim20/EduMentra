<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'tag', 'picture'])]
class Program extends Model
{
    public function programDetails(): HasMany
    {
        return $this->hasMany(ProgramDetail::class);
    }
}
