<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'email',
    'phone',
    'course_id',
    'learning_mode',
    'nationality',
    'message',
])]
class Contact extends Model
{
    public function course(): BelongsTo
    {
        return $this->belongsTo(ProgramDetail::class, 'course_id');
    }
}
