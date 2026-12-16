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
        Schema::create('programs_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->decimal('programming_duration', 8, 2);
            $table->string('duration_unit', 16);
            $table->unsignedSmallInteger('number_of_levels');
            $table->string('course_instructor', 150);
            $table->decimal('course_price', 10, 2);
            $table->longText('second_description');
            $table->json('features');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs_details');
    }
};
