<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('statistics', function (Blueprint $table) {
            // Add program name for direct text storage
            if (!Schema::hasColumn('statistics', 'program_name')) {
                $table->string('program_name')->nullable();
            }

            // Add value columns for flexible data storage
            if (!Schema::hasColumn('statistics', 'value_type')) {
                $table->string('value_type')->nullable(); // 'enrollment', 'graduation', 'male', 'female'
            }
            if (!Schema::hasColumn('statistics', 'value_count')) {
                $table->integer('value_count')->default(0);
            }
            if (!Schema::hasColumn('statistics', 'value_percentage')) {
                $table->decimal('value_percentage', 8, 2)->default(0);
            }
            if (!Schema::hasColumn('statistics', 'data_type')) {
                $table->string('data_type')->nullable(); // The type of statistics (enrollment, graduation, gender)
            }

            // Add notes column for any additional information
            if (!Schema::hasColumn('statistics', 'notes')) {
                $table->text('notes')->nullable();
            }

            // Add source sheet information
            if (!Schema::hasColumn('statistics', 'sheet_name')) {
                $table->string('sheet_name')->nullable();
            }
            if (!Schema::hasColumn('statistics', 'row_number')) {
                $table->integer('row_number')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('statistics', function (Blueprint $table) {
            $table->dropColumn([
                'program_name',
                'value_type',
                'value_count',
                'value_percentage',
                'data_type',
                'notes',
                'sheet_name',
                'row_number'
            ]);
        });
    }
};
