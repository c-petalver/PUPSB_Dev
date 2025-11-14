<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePasswordResetsTable extends Migration
{
    public function up()
    {
        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('password_resets');
    }
}

// This file is a duplicate migration for password_resets and should be deleted.
// You already have 2014_10_12_100000_create_password_resets_table.php for password_resets.
// If you want a users table migration, rename this file and class to CreateUsersTable and use the correct schema for users.
// Otherwise, delete this file to avoid migration and class name conflicts.