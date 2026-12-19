<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'tag', 'picture'])]
class Program extends Model
{
    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['name', 'description', 'tag'];
    }

    public function programDetails(): HasMany
    {
        return $this->hasMany(ProgramDetail::class);
    }
}
