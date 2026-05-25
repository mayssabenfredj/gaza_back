<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('organization_name')->default('Hand of Goodness');
            $table->string('email')->default('handgoodness1@gmail.com');
            $table->string('phone')->default('+972 56-709-0719');
            $table->string('whatsapp')->default('+972 56-709-0719');
            $table->string('location')->default('Gaza, Palestine');
            $table->string('location_ar')->default('غزة، فلسطين');
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('tiktok')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
