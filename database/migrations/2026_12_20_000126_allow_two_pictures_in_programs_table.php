<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->text('picture')->change();
        });

        DB::table('programs')->orderBy('id')->each(function (object $program): void {
            DB::table('programs')->where('id', $program->id)->update([
                'picture' => json_encode([$program->picture]),
            ]);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->json('picture')->change();
        });
    }

    /**
     * Reverse the migrations. Only the main picture of each program is kept.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->text('picture')->change();
        });

        DB::table('programs')->orderBy('id')->each(function (object $program): void {
            DB::table('programs')->where('id', $program->id)->update([
                'picture' => json_decode($program->picture, true)[0] ?? '',
            ]);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->string('picture')->change();
        });
    }
};
