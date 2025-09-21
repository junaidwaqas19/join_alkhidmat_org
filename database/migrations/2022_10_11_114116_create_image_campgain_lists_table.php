<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImageCampgainListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('image_campgain_lists', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('mi_path')->nullable();
            $table->bigInteger('campgain_image_id')->unsigned();
            $table->foreign('campgain_image_id')->references('id')->on('campgain_images')->onDelete('cascade');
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
        Schema::dropIfExists('image_campgain_lists');
    }
}
