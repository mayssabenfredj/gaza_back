<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_stage_images', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('campaign_stage_id');
            $table->string('image_path');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('campaign_stage_id')->references('id')->on('campaign_stages')->onDelete('cascade');
            $table->index('campaign_stage_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_stage_images');
    }
};
