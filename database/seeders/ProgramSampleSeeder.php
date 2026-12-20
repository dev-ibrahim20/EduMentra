<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProgramSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $picturePath = 'programs/programming-development.png';
        $disk = Storage::disk('public');

        if (! $disk->exists($picturePath)) {
            if (! $disk->put($picturePath, File::get(database_path('seeders/assets/programming-development.png')))) {
                throw new RuntimeException('تعذر تجهيز صورة البرنامج التجريبي.');
            }
        }

        $program = Program::firstOrCreate(
            ['name' => 'أساسيات البرمجة وتطوير الويب'],
            [
                'description' => 'ابدأ رحلتك في البرمجة من الأساسيات، وتعلّم بناء صفحات ويب تفاعلية بأسلوب عملي يناسب المبتدئين.',
                'tag' => 'برمجة وتطوير',
                'picture' => [$picturePath],
            ],
        );

        $program->programDetails()->firstOrCreate(
            ['course_instructor' => 'هيما'],
            [
                'programming_duration' => 3,
                'duration_unit' => 'months',
                'number_of_levels' => 4,
                'course_price' => 500,
                'second_description' => 'كورس تدريجي يبدأ بمبادئ البرمجة والتفكير المنطقي، ثم ينتقل إلى بناء صفحات ويب منظمة وتفاعلية. ستتعلم من خلال تطبيقات قصيرة ومشروع نهائي يجمع المهارات التي اكتسبتها.',
                'features' => [
                    'تأسيس في مفاهيم البرمجة والتفكير المنطقي',
                    'تطبيقات عملية خطوة بخطوة',
                    'التعرف على HTML وCSS وأساسيات JavaScript',
                    'تنفيذ مشروع ويب نهائي قابل للتطوير',
                ],
            ],
        );
    }
}
