<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('full_name', 150);
            $table->string('country_code', 3)->nullable();
            $table->string('country_name', 100)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('image', 255)->nullable();
            $table->text('content');
            // visible by default; admins may hide a review without deleting it.
            $table->enum('status', ['visible', 'hidden'])->default('visible')->index();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
