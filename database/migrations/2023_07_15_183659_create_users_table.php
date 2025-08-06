<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 150)->nullable();
            $table->string('sure_name', 150)->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('email', 200)->unique();
            $table->string('phone_number', 15)->nullable();
            $table->string('image')->nullable();
            $table->string('password', 200);
            $table->string('bearer_token')->unique()->nullable();
            $table->enum('role', ['admin', 'owner', 'user'])->default('user');
            $table->string('city')->nullable();
            $table->string('profession')->nullable();
            $table->integer('age')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->float('user_rateing', 8, 1)->nullable();
            $table->enum('status', [0, 1])->default(1)->comment('0 = De-Active, 1 = Active');
            $table->string('suspend_status')->default('unsuspend');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('users');
    }
};
