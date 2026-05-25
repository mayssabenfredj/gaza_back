<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignImagesTable extends Migration
{
    public function up()
    {
        Schema::create('campaign_images', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('campaign_id');
            $table->string('image_path');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
            $table->index('campaign_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaign_images');
    }
}
