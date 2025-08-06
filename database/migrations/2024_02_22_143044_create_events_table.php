<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('category_id');
            $table->string('event_name')->nullable();
            $table->string('event_image')->nullable();
            $table->string('location_city')->nullable();
            $table->longText('event_description')->nullable();
            $table->date('event_date')->nullable();
            $table->time('event_time')->nullable();
            $table->enum('allowed_person', [1, 2, 3])->default(1)->comment('1 = Male, 2 = Female, 3 = Both');
            $table->string('age_limitation')->nullable();
            $table->string('note')->nullable();
            $table->longText('note_describe')->nullable();
            $table->string('tag')->nullable();
            $table->string('event_link')->nullable();
            $table->date('last_deadline_date')->nullable();
            $table->time('last_deadline_time')->nullable();
            $table->double('tiktok_follower_limitation')->nullable();
            $table->boolean('submit_short_video_tiktok')->default(false);
            $table->boolean('submit_short_video_youtube')->default(false);
            $table->boolean('submit_short_video_instragram')->default(false);
            $table->double('instragram_follower_limitation')->nullable();
            $table->double('subscriber_limitation')->nullable();
            $table->boolean('gender_qualification')->default(false);
            $table->boolean('age_qualification')->default(false);
            $table->boolean('subscribe_qualification')->default(false);
            $table->string('event_contact_number')->nullable();
            $table->enum('status', [0, 1, 2])->default(1)->comment('0 = pending,1 = approve, 2 = rejected');
            $table->float('event_rating', 8, 1)->nullable();
            $table->string('task_deadline_date')->nullable();
            $table->string('task_deadline_time')->nullable();

            $table->boolean('instagram_follower_qualification')->nullable();
            $table->boolean('tiktok_follower_qualification')->nullable();

            $table->foreignId('province_id')->nullable()->constrained()->cascadeOnDelete()->restrictOnDelete();
            $table->longText('admin_report')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('events');
    }
};
