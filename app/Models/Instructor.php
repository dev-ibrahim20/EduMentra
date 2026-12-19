<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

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
    protected static function booted(): void
    {
        static::creating(function (Instructor $instructor): void {
            if (filled($instructor->slug)) {
                return;
            }

            $baseSlug = Str::slug($instructor->name) ?: 'instructor';
            $slug = $baseSlug;
            $suffix = 2;

            while (static::query()->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$suffix}";
                $suffix++;
            }

            $instructor->slug = $slug;
        });
    }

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
