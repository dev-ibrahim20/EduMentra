<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'description',
    'program_id',
])]
class LearningAction extends Model
{
    protected $table = 'learning_action';

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
