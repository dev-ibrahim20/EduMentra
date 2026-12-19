<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Translatable columns per table, mapped to the column type and optional length.
     *
     * @var array<string, array<string, array{0: string, 1?: int}>>
     */
    private const TRANSLATABLE_COLUMNS = [
        'customer_reviews' => [
            'name' => ['string', 150],
            'comment' => ['text'],
            'system_type' => ['string', 100],
        ],
        'events' => [
            'name' => ['string', 150],
            'title' => ['string', 200],
            'description' => ['text'],
            'second_description' => ['longText'],
            'location' => ['string', 255],
        ],
        'instructors' => [
            'name' => ['string', 150],
            'description' => ['text'],
            'specialization' => ['string', 150],
            'title_job' => ['string', 150],
            'language' => ['json'],
            'teaching_focus' => ['json'],
        ],
        'instructor_certificates' => [
            'name' => ['string', 200],
        ],
        'programs' => [
            'name' => ['string', 150],
            'description' => ['text'],
            'tag' => ['string', 80],
        ],
        'programs_details' => [
            'course_instructor' => ['string', 150],
            'second_description' => ['longText'],
            'features' => ['json'],
        ],
        'site_settings' => [
            'address' => ['text'],
        ],
    ];

    private const LOCALES = ['ar', 'zh'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::TRANSLATABLE_COLUMNS as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns): void {
                foreach ($columns as $column => $definition) {
                    $previousColumn = $column;

                    foreach (self::LOCALES as $locale) {
                        $type = $definition[0];
                        $translatedColumn = "{$column}_{$locale}";

                        $columnDefinition = isset($definition[1])
                            ? $table->{$type}($translatedColumn, $definition[1])
                            : $table->{$type}($translatedColumn);

                        $columnDefinition->nullable()->after($previousColumn);
                        $previousColumn = $translatedColumn;
                    }
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::TRANSLATABLE_COLUMNS as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns): void {
                $table->dropColumn(collect(array_keys($columns))
                    ->crossJoin(self::LOCALES)
                    ->map(fn (array $pair): string => "{$pair[0]}_{$pair[1]}")
                    ->all());
            });
        }
    }
};
