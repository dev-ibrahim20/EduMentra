<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\OfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'count_student', 'price_type', 'price', 'price_after_discount'])]
class Offer extends Model
{
    /** @use HasFactory<OfferFactory> */
    use HasFactory;

    use HasTranslations;

    /** The prices cover the whole course. */
    public const PRICE_TYPE_TOTAL = 'total';

    /** The prices are for one course hour. */
    public const PRICE_TYPE_HOURLY = 'hourly';

    public const PRICE_TYPES = [self::PRICE_TYPE_TOTAL, self::PRICE_TYPE_HOURLY];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'price_type' => self::PRICE_TYPE_TOTAL,
    ];

    /**
     * @return list<string>
     */
    public static function translatableAttributes(): array
    {
        return ['name'];
    }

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

    public function isHourly(): bool
    {
        return $this->price_type === self::PRICE_TYPE_HOURLY;
    }

    /**
     * The choice shown for the offer in the course application form, in each website language.
     *
     * @return array{en: string, ar: string, zh: string}
     */
    public function optionLabelTranslations(ProgramDetail $course): array
    {
        $names = $this->translations('name');
        $students = number_format($this->count_student);
        $originalPrice = number_format((float) $this->price, 2);
        $discountedPrice = number_format((float) $this->price_after_discount, 2);

        if ($this->isHourly()) {
            $durations = $course->durationTranslations();
            $hourlySavings = number_format((float) $this->price - (float) $this->price_after_discount, 2);

            return [
                'en' => "{$names['en']} — {$durations['en']} — \${$discountedPrice} per hour (was \${$originalPrice}, save \${$hourlySavings} per hour)",
                'ar' => "{$names['ar']} — {$durations['ar']} — سعر الساعة \${$discountedPrice} بدلًا من \${$originalPrice}، توفر \${$hourlySavings} في الساعة",
                'zh' => "{$names['zh']} — {$durations['zh']} — 每小时 \${$discountedPrice}，原价 \${$originalPrice}，每小时节省 \${$hourlySavings}",
            ];
        }

        $discount = number_format($this->discountPercentage(), 2);

        return [
            'en' => "{$names['en']} — {$students} students — \${$discountedPrice} (was \${$originalPrice}, {$discount}% off)",
            'ar' => "{$names['ar']} — {$students} طلاب — بعد الخصم \${$discountedPrice} بدلًا من \${$originalPrice}، خصم {$discount}%",
            'zh' => "{$names['zh']} — {$students} 名学生 — 折后 \${$discountedPrice}，原价 \${$originalPrice}，优惠 {$discount}%",
        ];
    }

    public function discountPercentage(): float
    {
        $price = (float) $this->price;

        if ($price <= 0) {
            return 0.0;
        }

        return (($price - (float) $this->price_after_discount) / $price) * 100;
    }

    /**
     * The price of one course hour after the discount, or null when the course is not measured in hours.
     */
    public function hourlyPriceFor(ProgramDetail $course): ?float
    {
        return $this->pricePerHour((float) $this->price_after_discount, $course);
    }

    /**
     * The price of one course hour before the discount, or null when the course is not measured in hours.
     */
    public function originalHourlyPriceFor(ProgramDetail $course): ?float
    {
        return $this->pricePerHour((float) $this->price, $course);
    }

    /**
     * The price of the whole course after the discount.
     */
    public function totalPriceFor(ProgramDetail $course): float
    {
        return $this->priceForCourse((float) $this->price_after_discount, $course);
    }

    /**
     * The price of the whole course before the discount.
     */
    public function originalTotalPriceFor(ProgramDetail $course): float
    {
        return $this->priceForCourse((float) $this->price, $course);
    }

    /**
     * The amount saved on the whole course.
     */
    public function savingsFor(ProgramDetail $course): float
    {
        return $this->originalTotalPriceFor($course) - $this->totalPriceFor($course);
    }

    private function priceForCourse(float $price, ProgramDetail $course): float
    {
        return $this->isHourly() ? $price * (float) $course->programming_duration : $price;
    }

    private function pricePerHour(float $price, ProgramDetail $course): ?float
    {
        $hours = (float) $course->programming_duration;

        if ($course->duration_unit !== 'hours' || $hours <= 0) {
            return null;
        }

        return $this->isHourly() ? $price : $price / $hours;
    }
}
