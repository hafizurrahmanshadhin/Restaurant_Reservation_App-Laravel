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
        Schema::create('admin_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('post_title');
            $table->longText('description')->nullable();
            $table->string('post_video')->nullable();
            $table->string('post_thumbnail_image')->default('uploads/post/image/default_post_thumbnail_image.jpg');
            $table->enum('status', [0, 1])->default(1)->comment('0 = De-Active, 1 = Active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_posts');
    }
};
