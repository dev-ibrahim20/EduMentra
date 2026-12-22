<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'required_course_id',
    'offer_snapshot',
    'name',
    'gender',
    'whatsapp_number',
    'nationality',
    'city',
    'age',
    'learning_mode',
    'message_note',
    'current_level',
    'language_communication',
])]
class CourseApplication extends Model
{
    public function requiredCourse(): BelongsTo
    {
        return $this->belongsTo(ProgramDetail::class, 'required_course_id');
    }

    protected function casts(): array
    {
        return [
            'age' => 'integer',
            'offer_snapshot' => 'array',
        ];
    }
}
