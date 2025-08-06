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
        Schema::create('firebase_user_auth_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('uid',255)->unique();
            $table->string('email',255)->unique();
            $table->text('firebase_token');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('firebase_user_auth_tokens');
    }
};
