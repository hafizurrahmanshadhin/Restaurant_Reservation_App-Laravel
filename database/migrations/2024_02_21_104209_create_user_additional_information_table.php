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
        Schema::create('user_additional_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained();
            $table->string('name_of_business', 150)->nullable();
            $table->string('instagram_profile_name')->nullable();
            $table->double('instagram_followers')->nullable();
            $table->string('tiktok_profile_name')->nullable();
            $table->double('tiktok_followers')->nullable();
            $table->string('youtube_channel_name')->nullable();
            $table->double('youtube_subscribers')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_additional_information');
    }
};
