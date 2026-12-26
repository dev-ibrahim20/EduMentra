<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

#[Fillable([
    'program_id',
    'course_name',
    'picture',
    'programming_duration',
    'duration_unit',
    'number_of_levels',
    'course_instructor',
    'course_price',
    'second_description',
    'features',
])]
class ProgramDetail extends Model
{
    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['course_name', 'course_instructor', 'second_description', 'features'];
    }

    /**
     * @return list<string>
     */
    public static function translatableListAttributes(): array
    {
        return ['features'];
    }

    protected $table = 'programs_details';

    protected function casts(): array
    {
        return [
            'programming_duration' => 'decimal:2',
            'number_of_levels' => 'integer',
            'course_price' => 'decimal:2',
            'features' => 'array',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function courseApplications(): HasMany
    {
        return $this->hasMany(CourseApplication::class, 'required_course_id');
    }

    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class, 'offer_program_detail');
    }

    /**
     * The public URL of the course's own picture, or its program's main picture when it has none.
     */
    public function pictureUrl(): ?string
    {
        return filled($this->picture) ? asset('storage/'.$this->picture) : $this->program?->pictureUrl();
    }

    /**
     * The course's own name, or its program's name for courses saved before course names existed.
     */
    public function displayName(): string
    {
        return filled($this->course_name) ? (string) $this->course_name : (string) $this->program?->name;
    }

    /**
     * The display name in English, Arabic and Chinese, falling back to the program's name.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function displayNameTranslations(): array
    {
        return filled($this->course_name)
            ? $this->translations('course_name')
            : $this->program->translations('name');
    }

    /**
     * The website language switcher attributes for the display name.
     */
    public function displayNameAttributes(): HtmlString
    {
        return static::translationDataAttributes($this->displayNameTranslations());
    }

    public function priceLabel(): string
    {
        return rtrim(rtrim(number_format((float) $this->course_price, 2, '.', ''), '0'), '.');
    }

    /**
     * The course duration with its unit in each website language.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function durationTranslations(): array
    {
        $duration = (float) $this->programming_duration;
        $formattedDuration = rtrim(rtrim(number_format($duration, 2, '.', ''), '0'), '.');
        [$englishUnit, $chineseUnit] = match ($this->duration_unit) {
            'hours' => ['hour', '小时'],
            'days' => ['day', '天'],
            'months' => ['month', '个月'],
        };

        return [
            'en' => $formattedDuration.' '.Str::plural($englishUnit, $duration === 1.0 ? 1 : 2),
            'ar' => $this->durationLabel(),
            'zh' => $formattedDuration.' '.$chineseUnit,
        ];
    }

    public function durationLabel(): string
    {
        $duration = (float) $this->programming_duration;
        $formattedDuration = rtrim(rtrim(number_format($duration, 2, '.', ''), '0'), '.');

        if ($duration === 1.0) {
            return match ($this->duration_unit) {
                'hours' => 'ساعة واحدة',
                'days' => 'يوم واحد',
                'months' => 'شهر واحد',
            };
        }

        if ($duration === 2.0) {
            return match ($this->duration_unit) {
                'hours' => 'ساعتان',
                'days' => 'يومان',
                'months' => 'شهران',
            };
        }

        $unit = match ($this->duration_unit) {
            'hours' => $duration >= 3 && $duration <= 10 && floor($duration) === $duration ? 'ساعات' : 'ساعة',
            'days' => $duration >= 3 && $duration <= 10 && floor($duration) === $duration ? 'أيام' : 'يوم',
            'months' => $duration >= 3 && $duration <= 10 && floor($duration) === $duration ? 'أشهر' : 'شهر',
        };

        return $formattedDuration.' '.$unit;
    }
}
