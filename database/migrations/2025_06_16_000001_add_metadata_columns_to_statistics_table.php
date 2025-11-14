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
        Schema::table('statistics', function (Blueprint $table) {
            // Add columns if they don't exist
            if (!Schema::hasColumn('statistics', 'semester_id')) {
                $table->unsignedBigInteger('semester_id')->nullable();
                $table->foreign('semester_id')->references('semester_id')->on('dimsemester');
            }
            
            if (!Schema::hasColumn('statistics', 'education_level_id')) {
                $table->unsignedBigInteger('education_level_id')->nullable();
                $table->foreign('education_level_id')->references('education_level_id')->on('dimeducationlevel');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->dropForeign(['semester_id']);
            $table->dropColumn('semester_id');
            
            $table->dropForeign(['education_level_id']);
            $table->dropColumn('education_level_id');
        });
    }
};
