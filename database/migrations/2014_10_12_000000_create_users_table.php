<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username_id')->unique();
            $table->string('volunteer_name');
            $table->string('father_name')->nullable();
            $table->date('dob')->nullable();
            $table->string('volunteer_type',100)->nullable();
            $table->string('blood_group', 100)->nullable();
            $table->string('gender', 100);
            $table->string('cnic_no')->nullable()->unique();
            $table->string('mobile_no')->unique();
            $table->string('emergency_contact_no')->nullable();
            $table->string('country_name');
            $table->string('city_name');
            $table->string('office_Location')->nullable();
            $table->string('email')->unique();

            // soical media links
            $table->string('facebook_link')->nullable();
            $table->string('twiiter_link')->nullable();
            $table->string('instagram_link')->nullable();
            $table->string('linkedln_link')->nullable();

            // Working Time
            $table->string('working_shift')->nullable();
            $table->string('Working_days')->nullable();
            //known about
            $table->text('description')->nullable();

            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->string('approved_date')->nullable();
            $table->string('blocked_date')->nullable();
            $table->string('status', 100)->default('pending');
            $table->bigInteger('admin_user_id')->unsigned()->nullable();
            $table->string('profile_photo_path')->nullable();
            $table->text('IP_Address')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

          //  $table->foreign('admin_user_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
