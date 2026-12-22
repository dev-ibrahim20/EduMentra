<?php

namespace App\Models;

use Database\Factories\OfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'count_student', 'price', 'price_after_discount'])]
class Offer extends Model
{
    /** @use HasFactory<OfferFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'count_student' => 'integer',
            'price' => 'decimal:2',
            'price_after_discount' => 'decimal:2',
        ];
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(ProgramDetail::class, 'offer_program_detail');
    }

    public function discountPercentage(): float
    {
        $price = (float) $this->price;

        if ($price <= 0) {
            return 0.0;
        }

        return (($price - (float) $this->price_after_discount) / $price) * 100;
    }

    public function hourlyPriceFor(ProgramDetail $course): ?float
    {
        $hours = (float) $course->programming_duration;

        if ($course->duration_unit !== 'hours' || $hours <= 0) {
            return null;
        }

        return (float) $this->price_after_discount / $hours;
    }
}
