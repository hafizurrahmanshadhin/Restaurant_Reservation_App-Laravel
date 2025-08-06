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
        Schema::create('event_food', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('category_id');
            $table->integer('event_id');
            $table->string('food_title');
            $table->longText('event_description');
            $table->string('location_city')->nullable();
            $table->date('event_date');
            $table->time('event_time');
            $table->date('last_deadline_date');
            $table->time('last_deadline_time');
            $table->enum('status', [0, 1, 2])->default(0)->comment('0 = pending,1 = approve, 2 = rejected');
            $table->string('event_rating')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_food');
    }
};
