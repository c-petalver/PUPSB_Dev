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
        Schema::create('revoked_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('token_id')->unique(); // JWT ID (jti claim)
            $table->string('token_hash'); // Hashed token for additional security
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_type')->nullable(); // 'admin' or 'user'
            $table->timestamp('revoked_at');
            $table->timestamp('expires_at');
            $table->string('revoked_by')->nullable(); // Who revoked the token
            $table->string('reason')->nullable(); // Reason for revocation
            $table->timestamps();

            $table->index(['token_id', 'expires_at']);
            $table->index(['user_id', 'user_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revoked_tokens');
    }
};