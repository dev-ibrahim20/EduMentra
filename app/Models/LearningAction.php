<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'items',
    'program_id',
])]
class LearningAction extends Model
{
    protected $table = 'learning_action';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'json:unicode',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
