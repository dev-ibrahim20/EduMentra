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

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'time' => 'decimal:2',
            'event_price' => 'decimal:2',
        ];
    }
}
