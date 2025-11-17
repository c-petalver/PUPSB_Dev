<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create upload_types table
        Schema::create('upload_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Create uploads table to track each upload session
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_type_id')->constrained('upload_types');
            $table->foreignId('admin_id')->constrained('admin');
            $table->string('file_name');
            $table->timestamps();
        });

        // Create statistics table
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_year_id')->nullable();
            $table->foreignId('year_level_id')->nullable();
            $table->foreignId('degree_id')->nullable();
            $table->foreignId('program_id')->nullable();
            $table->foreignId('campus_id')->nullable();
            $table->integer('enrollment_count')->default(0);
            $table->decimal('enrollment_percentage', 5, 2)->default(0);
            $table->integer('graduate_count')->default(0);
            $table->decimal('graduate_percentage', 5, 2)->default(0);
            $table->integer('male_count')->default(0);
            $table->decimal('male_percentage', 5, 2)->default(0);
            $table->integer('female_count')->default(0);
            $table->decimal('female_percentage', 5, 2)->default(0);
            $table->foreignId('upload_id')->constrained('uploads');
            $table->timestamps();
        });
        
        // Insert default upload types
        DB::table('upload_types')->insert([
            ['name' => 'enrollment', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'graduation', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('statistics');
        Schema::dropIfExists('uploads');
        Schema::dropIfExists('upload_types');
    }
};
