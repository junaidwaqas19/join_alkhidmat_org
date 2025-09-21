<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampgainImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campgain_images', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('admin_user_id')->unsigned();
            $table->string('campgain_title');
            $table->string('campagin_Image_frame',);
            $table->integer('downloads')->unsigned()->nullable()->default(0);
            $table->integer('total_vistors')->unsigned()->nullable()->default(0);
            $table->string('status', 100)->nullable()->default('In-Active');

            $table->foreign('admin_user_id')->references('id')->on('admins')->onDelete('cascade');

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
        Schema::dropIfExists('campgain_images');
    }
}
