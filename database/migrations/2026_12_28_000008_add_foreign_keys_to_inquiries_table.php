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
        Schema::table('inquiries', function (Blueprint $table) {
            $table->foreignId('admission_path_id')
                ->nullable()
                ->constrained('admission_paths')
                ->nullOnDelete();

            $table->foreignId('study_program_id')
                ->nullable()
                ->constrained('study_programs')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('admission_path_id');
            $table->dropConstrainedForeignId('study_program_id');
        });
    }
};
