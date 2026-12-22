<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'program_id',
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
        return ['course_instructor', 'second_description', 'features'];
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

    public function priceLabel(): string
    {
        return rtrim(rtrim(number_format((float) $this->course_price, 2, '.', ''), '0'), '.');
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
