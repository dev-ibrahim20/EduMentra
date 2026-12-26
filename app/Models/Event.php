<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'title',
    'description',
    'second_description',
    'date',
    'event_time',
    'time',
    'duration_unit',
    'location',
    'picture',
    'event_price',
])]
class Event extends Model
{
    use HasTranslations;

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['name', 'title', 'description', 'second_description', 'location'];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event): void {
            if (filled($event->slug)) {
                return;
            }

            $baseSlug = Str::slug($event->title ?: $event->name) ?: 'event';
            $slug = $baseSlug;
            $suffix = 2;

            while (static::query()->where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$suffix}";
                $suffix++;
            }

            $event->slug = $slug;
        });
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * The event duration with its unit in each website language.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function durationTranslations(): array
    {
        $duration = (float) $this->time;
        $formattedDuration = rtrim(rtrim(number_format($duration, 2, '.', ''), '0'), '.');
        $isHours = $this->duration_unit === 'hours';
        $usesArabicPlural = $duration >= 3 && $duration <= 10 && floor($duration) === $duration;

        return [
            'en' => $formattedDuration.' '.Str::plural($isHours ? 'hour' : 'day', $duration === 1.0 ? 1 : 2),
            'ar' => match (true) {
                $duration === 1.0 => $isHours ? 'ساعة واحدة' : 'يوم واحد',
                $duration === 2.0 => $isHours ? 'ساعتان' : 'يومان',
                $usesArabicPlural => $formattedDuration.' '.($isHours ? 'ساعات' : 'أيام'),
                default => $formattedDuration.' '.($isHours ? 'ساعة' : 'يوم'),
            },
            'zh' => $formattedDuration.' '.($isHours ? '小时' : '天'),
        ];
    }

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'time' => 'decimal:2',
            'event_price' => 'decimal:2',
        ];
    }
}
