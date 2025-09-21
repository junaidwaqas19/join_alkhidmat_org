<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('type')->nullable();
            $table->string('password');
            $table->foreignId('current_team_id')->nullable();
            $table->string('gender', 100);
            $table->text('profile_photo_path')->nullable();
            $table->string('office_Location')->nullable();

            // soical media links

            $table->string('desgination');
            $table->string('facebook_link')->nullable();
            $table->string('twiiter_link')->nullable();
            $table->string('instagram_link')->nullable();
            $table->string('linkedln_link')->nullable();
            $table->rememberToken();
            $table->string('status')->default('Active')->nullable();
            $table->timestamp('email_verified_at')->nullable();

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
        Schema::dropIfExists('admins');
    }
}
