<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('upload_file', function (Blueprint $table) {
            $table->id();
            // Add your file-related fields below. For example:
            $table->string('filename');
            $table->string('path');
            // If you need to relate this to another table, add a foreign key:
            // $table->unsignedBigInteger('upload_id');
            // $table->foreign('upload_id')->references('id')->on('uploads')->onDelete('cascade');

            // Timestamps (created_at and updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('upload_file');
    }
};
