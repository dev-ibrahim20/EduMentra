<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    'event_price',
])]
class Event extends Model
{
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
