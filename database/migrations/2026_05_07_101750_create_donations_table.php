<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDonationsTable extends Migration
{
    public function up()
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('campaign_id')->nullable();
            $table->string('payment_method');
            $table->string('receipt_image_path');
            $table->string('amount');
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->boolean('is_zakat')->default(false);
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->timestamps();

            $table->foreign('campaign_id')->references('id')->on('campaigns')->nullOnDelete();
            $table->index('campaign_id');
            $table->index('status');
            $table->index('is_zakat');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('donations');
    }
}
