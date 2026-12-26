<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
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
    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['name', 'description', 'specialization', 'title_job', 'language', 'teaching_focus'];
    }

    /**
     * @return list<string>
     */
    public static function translatableListAttributes(): array
    {
        return ['language', 'teaching_focus'];
    }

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

    /**
     * The teaching format in each website language.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function teacherFormatTranslations(): array
    {
        return match ($this->teacher_format) {
            'online' => ['en' => 'Online', 'ar' => 'أونلاين', 'zh' => '线上'],
            'in_person' => ['en' => 'In person', 'ar' => 'حضوري', 'zh' => '线下'],
            'hybrid' => ['en' => 'Hybrid', 'ar' => 'هجين', 'zh' => '线上线下结合'],
            default => array_fill_keys(['en', 'ar', 'zh'], (string) $this->teacher_format),
        };
    }

    /**
     * The years of teaching experience in each website language.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function experienceTranslations(): array
    {
        $years = (int) $this->experience;
        $arabicYears = match (true) {
            $years === 1 => 'سنة واحدة',
            $years === 2 => 'سنتين',
            $years >= 3 && $years <= 10 => "{$years} سنوات",
            default => "{$years} سنة",
        };

        return [
            'en' => $years.' '.Str::plural('year', $years).' of teaching experience',
            'ar' => "خبرة {$arabicYears} في التدريس",
            'zh' => "{$years} 年教学经验",
        ];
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
