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
        Schema::create('course_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('required_course_id')
                ->constrained('programs_details')
                ->restrictOnDelete();
            $table->string('name', 150);
            $table->string('gender', 10);
            $table->string('whatsapp_number', 16);
            $table->string('nationality', 100);
            $table->string('city', 100);
            $table->unsignedTinyInteger('age');
            $table->string('learning_mode', 20);
            $table->text('message_note')->nullable();
            $table->string('current_level', 20);
            $table->string('language_communication', 20);
            $table->index(['current_level', 'learning_mode']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_applications');
    }
};
