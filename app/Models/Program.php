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

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'picture' => 'array',
        ];
    }

    /**
     * The public URL of the main picture (0) or the second picture (1).
     */
    public function pictureUrl(int $index = 0): ?string
    {
        $path = $this->picture[$index] ?? null;

        return filled($path) ? asset('storage/'.$path) : null;
    }

    public function programDetails(): HasMany
    {
        return $this->hasMany(ProgramDetail::class);
    }

    /**
     * The program's learning actions, oldest first.
     */
    public function learningActions(): HasMany
    {
        return $this->hasMany(LearningAction::class)->orderBy('id');
    }

    /**
     * The program's features in their display order.
     */
    public function features(): HasMany
    {
        return $this->hasMany(ProgramFeature::class)->orderBy('number');
    }
}
