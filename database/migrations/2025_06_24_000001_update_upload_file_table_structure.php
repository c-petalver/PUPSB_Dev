<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('upload_file', function (Blueprint $table) {
            // Drop old columns if they exist
            $table->dropColumn(['filename', 'path']);
            
            // Add new columns
            $table->unsignedBigInteger('admin_id');
            $table->string('file_name');
            $table->integer('file_size_kb');
            $table->string('file_type');
            $table->timestamp('upload_date');
            $table->boolean('approved')->default(false);
            $table->string('data_type');
            $table->unsignedBigInteger('campus_id');
            $table->unsignedBigInteger('school_year_id');
            $table->unsignedBigInteger('semester_id');
            $table->unsignedBigInteger('education_level_id');
            $table->unsignedBigInteger('program_id');
            
            // Add foreign key constraints
            $table->foreign('admin_id')->references('id')->on('admins');
            $table->foreign('campus_id')->references('campus_id')->on('campuses');
            $table->foreign('school_year_id')->references('school_year_id')->on('school_years');
            $table->foreign('semester_id')->references('semester_id')->on('dimsemester');
            $table->foreign('education_level_id')->references('level_id')->on('dimeducationlevel');
            $table->foreign('program_id')->references('type_id')->on('dimprogramtype');
        });
    }

    public function down()
    {
        Schema::table('upload_file', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['admin_id']);
            $table->dropForeign(['campus_id']);
            $table->dropForeign(['school_year_id']);
            $table->dropForeign(['semester_id']);
            $table->dropForeign(['education_level_id']);
            $table->dropForeign(['program_id']);
            
            // Drop columns
            $table->dropColumn([
                'admin_id',
                'file_name',
                'file_size_kb',
                'file_type',
                'upload_date',
                'approved',
                'data_type',
                'campus_id',
                'school_year_id',
                'semester_id',
                'education_level_id',
                'program_id'
            ]);
            
            // Restore original columns
            $table->string('filename');
            $table->string('path');
        });
    }
};
