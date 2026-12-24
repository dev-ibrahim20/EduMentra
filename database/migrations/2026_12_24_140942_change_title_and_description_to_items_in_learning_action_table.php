<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Let a learning action hold several items, each a title with its own description.
     * The existing title and description become the first item.
     */
    public function up(): void
    {
        Schema::table('learning_action', function (Blueprint $table) {
            $table->json('items')->nullable()->after('id');
        });

        foreach (DB::table('learning_action')->get(['id', 'title', 'description']) as $learningAction) {
            DB::table('learning_action')->where('id', $learningAction->id)->update([
                'items' => json_encode([[
                    'title' => (string) $learningAction->title,
                    'description' => (string) $learningAction->description,
                ]], JSON_UNESCAPED_UNICODE),
            ]);
        }

        Schema::table('learning_action', function (Blueprint $table) {
            $table->dropColumn(['title', 'description']);
        });

        Schema::table('learning_action', function (Blueprint $table) {
            $table->json('items')->nullable(false)->change();
        });
    }

    /**
     * Keep only the first item's title and description.
     */
    public function down(): void
    {
        Schema::table('learning_action', function (Blueprint $table) {
            $table->string('title', 150)->default('')->after('id');
            $table->text('description')->nullable()->after('title');
        });

        foreach (DB::table('learning_action')->get(['id', 'items']) as $learningAction) {
            $firstItem = json_decode((string) $learningAction->items, true)[0] ?? [];

            DB::table('learning_action')->where('id', $learningAction->id)->update([
                'title' => mb_substr((string) ($firstItem['title'] ?? ''), 0, 150),
                'description' => (string) ($firstItem['description'] ?? ''),
            ]);
        }

        Schema::table('learning_action', function (Blueprint $table) {
            $table->dropColumn('items');
        });
    }
};
