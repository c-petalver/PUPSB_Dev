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
        Schema::create('program_matching_patterns', function (Blueprint $table) {
            $table->id();
            $table->string('input_pattern', 500); // The input program name pattern
            $table->string('matched_program_id'); // The program ID it successfully matched to
            $table->string('matched_program_name', 500); // The actual program name it matched to
            $table->string('matching_strategy', 100); // Which strategy was successful
            $table->integer('success_count')->default(1); // How many times this pattern worked
            $table->integer('failure_count')->default(0); // How many times it failed
            $table->float('confidence_score')->default(1.0); // Calculated confidence (0-1)
            $table->json('metadata')->nullable(); // Additional matching data
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['input_pattern']);
            $table->index(['matched_program_id']);
            $table->index(['confidence_score']);
            $table->index(['success_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_matching_patterns');
    }
};
