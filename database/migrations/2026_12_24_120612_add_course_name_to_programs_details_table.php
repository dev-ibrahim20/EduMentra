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
        Schema::table('programs_details', function (Blueprint $table) {
            $table->string('course_name', 150)->nullable()->after('program_id');
            $table->string('course_name_ar', 150)->nullable()->after('course_name');
            $table->string('course_name_zh', 150)->nullable()->after('course_name_ar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs_details', function (Blueprint $table) {
            $table->dropColumn(['course_name', 'course_name_ar', 'course_name_zh']);
        });
    }
};
