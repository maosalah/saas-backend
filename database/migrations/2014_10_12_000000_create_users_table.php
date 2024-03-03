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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_password_update')->nullable();
            $table->string('password');
            $table->boolean('is_admin')->default(0);    
            $table->string('facebook_id')->nullable();
            $table->string('google_id')->nullable();
            $table->string('microsoft_id')->nullable();
            $table->string('avatar')->nullable();

            $table->string('timezone')->nullable();
            $table->string('locale')->nullable();
            $table->boolean("status")->default(true);
            // selected_team
            $table->integer('current_team_id')->nullable();
            $table->string("reason")->nullable();
            $table->string("theme")->default("light");

            $table->text('google2fa_secret')->nullable();
            $table->boolean('google2fa_enable')->default(false);
            // notification
            $table->json("notification_email")->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
