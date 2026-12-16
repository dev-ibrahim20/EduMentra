<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'description',
    'topic',
    'picture',
])]
class LearningAction extends Model
{
    protected $table = 'learning_action';

    protected function casts(): array
    {
        return [
            'picture' => 'array',
        ];
    }
}
