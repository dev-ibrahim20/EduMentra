<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Link each learning action to a program instead of a free-text topic, and drop its pictures.
     * A topic that matches a program name (English, Arabic or Chinese) is linked to that program;
     * other rows keep an empty program until an admin picks one.
     */
    public function up(): void
    {
        Schema::table('learning_action', function (Blueprint $table) {
            $table->foreignId('program_id')->nullable()->after('description')->constrained('programs')->nullOnDelete();
        });

        $programs = DB::table('programs')->get(['id', 'name', 'name_ar', 'name_zh']);
        $picturePaths = [];

        foreach (DB::table('learning_action')->get(['id', 'topic', 'picture']) as $learningAction) {
            $topic = mb_strtolower(trim((string) $learningAction->topic));
            $program = $programs->first(fn (object $program): bool => collect([$program->name, $program->name_ar, $program->name_zh])
                ->filter()
                ->contains(fn (string $name): bool => mb_strtolower(trim($name)) === $topic));

            if ($program !== null) {
                DB::table('learning_action')->where('id', $learningAction->id)->update(['program_id' => $program->id]);
            }

            array_push($picturePaths, ...array_filter((array) json_decode((string) $learningAction->picture, true), 'is_string'));
        }

        Schema::table('learning_action', function (Blueprint $table) {
            $table->dropColumn(['topic', 'picture']);
        });

        $this->deletePictures($picturePaths);
    }

    /**
     * Restore the topic column from the linked program's name. The deleted pictures cannot be restored.
     */
    public function down(): void
    {
        Schema::table('learning_action', function (Blueprint $table) {
            $table->string('topic', 150)->default('')->after('description');
            $table->json('picture')->nullable()->after('topic');
        });

        foreach (DB::table('learning_action')->whereNotNull('program_id')->get(['id', 'program_id']) as $learningAction) {
            DB::table('learning_action')->where('id', $learningAction->id)->update([
                'topic' => mb_substr((string) DB::table('programs')->where('id', $learningAction->program_id)->value('name'), 0, 150),
            ]);
        }

        DB::table('learning_action')->update(['picture' => '[]']);

        Schema::table('learning_action', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_id');
        });
    }

    /**
     * Only files inside the learning-actions folder are removed, since no other table points to them.
     *
     * @param  array<int, string>  $paths
     */
    private function deletePictures(array $paths): void
    {
        $disk = Storage::disk('public');

        foreach ($paths as $path) {
            if (! str_starts_with($path, 'learning-actions/') || str_contains($path, '..')) {
                continue;
            }

            if ($disk->exists($path) && ! $disk->delete($path)) {
                Log::warning('Could not delete a learning action picture.', ['path' => $path]);
            }
        }
    }
};
