<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignsTable extends Migration
{
    public function up()
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('cover_image');
            $table->string('title_en');
            $table->string('title_ar');
            $table->text('description_en');
            $table->text('description_ar');
            $table->string('cta_text_en');
            $table->string('cta_text_ar');
            $table->text('long_description_en')->nullable();
            $table->text('long_description_ar')->nullable();
            $table->double('goal_amount')->nullable();
            $table->double('raised_amount')->nullable()->default(0);
            $table->integer('beneficiaries')->nullable();
            $table->integer('volunteers')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('location')->nullable();
            $table->string('location_ar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaigns');
    }
}
