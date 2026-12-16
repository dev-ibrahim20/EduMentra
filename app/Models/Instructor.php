<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'description',
    'specialization',
    'picture',
    'title_job',
    'language',
    'teacher_format',
    'teaching_focus',
    'experience',
])]
class Instructor extends Model
{
    protected function casts(): array
    {
        return [
            'language' => 'array',
            'teaching_focus' => 'array',
            'experience' => 'integer',
        ];
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(InstructorCertificate::class);
    }
}
