<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('upload_file', function (Blueprint $table) {
            $table->boolean('approved')->default(false)->after('upload_date');
            // if you also need updated_at or file_path back, add them here:
            // $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->after('approved');
            // $table->string('file_path')->nullable()->after('approved');
        });
    }
    
    public function down()
    {
        Schema::table('upload_file', function (Blueprint $table) {
            $table->dropColumn(['approved' /*, 'updated_at', 'file_path' */]);
        });
    }
    
};
