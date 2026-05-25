<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('volunteer_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email', 191)->index();
            $table->string('phone', 50);
            $table->string('country_code', 3)->nullable();
            $table->string('country_name', 100);
            $table->string('address', 255)->nullable();
            $table->text('about');
            $table->text('why_join');
            $table->text('how_help');
            // pending → contacted → approved | rejected
            $table->enum('status', ['pending', 'contacted', 'approved', 'rejected'])
                ->default('pending')
                ->index();
            $table->text('admin_notes')->nullable();
            $table->string('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_applications');
    }
};
