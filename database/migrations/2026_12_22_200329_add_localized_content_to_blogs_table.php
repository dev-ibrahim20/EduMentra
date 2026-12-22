<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('short_description_en')->nullable()->after('short_description');
            $table->string('short_description_ar')->nullable()->after('short_description_en');
            $table->string('short_description_zh')->nullable()->after('short_description_ar');
            $table->longText('detailed_description_en')->nullable()->after('detailed_description');
            $table->longText('detailed_description_ar')->nullable()->after('detailed_description_en');
            $table->longText('detailed_description_zh')->nullable()->after('detailed_description_ar');
            $table->string('tag_one_en', 80)->nullable()->after('tag_one');
            $table->string('tag_one_ar', 80)->nullable()->after('tag_one_en');
            $table->string('tag_one_zh', 80)->nullable()->after('tag_one_ar');
            $table->string('tag_two_en', 80)->nullable()->after('tag_two');
            $table->string('tag_two_ar', 80)->nullable()->after('tag_two_en');
            $table->string('tag_two_zh', 80)->nullable()->after('tag_two_ar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'short_description_en',
                'short_description_ar',
                'short_description_zh',
                'detailed_description_en',
                'detailed_description_ar',
                'detailed_description_zh',
                'tag_one_en',
                'tag_one_ar',
                'tag_one_zh',
                'tag_two_en',
                'tag_two_ar',
                'tag_two_zh',
            ]);
        });
    }
};
