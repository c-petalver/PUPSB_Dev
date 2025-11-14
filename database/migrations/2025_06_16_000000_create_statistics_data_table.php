<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('statistics_data', function (Blueprint $table) {
            $table->id();
            $table->string('program');
            $table->string('type'); // 'enrollment' or 'graduation'
            $table->string('academic_year')->nullable();
            $table->string('year_level')->nullable(); // For enrollment
            $table->string('semester')->nullable(); // For enrollment
            $table->integer('enrollment_count')->nullable();
            $table->string('graduation_year')->nullable(); // For graduation
            $table->integer('graduates_count')->nullable();
            $table->timestamps();

            // Indexes for better performance
            $table->index('type');
            $table->index('program');
            $table->index('academic_year');
        });
    }

    public function down()
    {
        Schema::dropIfExists('statistics_data');
    }
};
