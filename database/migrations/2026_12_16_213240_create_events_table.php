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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('title', 200);
            $table->text('description');
            $table->longText('second_description');
            $table->date('date');
            $table->time('event_time');
            $table->decimal('time', 8, 2);
            $table->string('duration_unit', 10);
            $table->string('location', 255);
            $table->decimal('event_price', 10, 2);
            $table->index(['date', 'event_time']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
