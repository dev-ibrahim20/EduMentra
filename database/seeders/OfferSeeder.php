<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\ProgramDetail;
use Illuminate\Database\Seeder;
use RuntimeException;

class OfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseIds = ProgramDetail::query()
            ->where('duration_unit', 'hours')
            ->pluck('id');

        if ($courseIds->isEmpty()) {
            throw new RuntimeException('أضف كورسًا واحدًا على الأقل بوحدة الساعات قبل إنشاء بيانات العروض.');
        }

        Offer::factory()
            ->create()
            ->courses()
            ->sync($courseIds);
    }
}
