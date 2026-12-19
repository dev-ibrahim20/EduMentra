<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        DB::table('instructors')
            ->select(['id', 'name'])
            ->orderBy('id')
            ->chunkById(200, function ($instructors): void {
                foreach ($instructors as $instructor) {
                    $slug = Str::slug($instructor->name) ?: 'instructor';

                    DB::table('instructors')
                        ->where('id', $instructor->id)
                        ->update(['slug' => "{$slug}-{$instructor->id}"]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
