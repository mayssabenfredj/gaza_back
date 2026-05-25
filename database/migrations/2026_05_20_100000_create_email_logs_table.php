<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailLogsTable extends Migration
{
    public function up()
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 32); // custom | campaign_announcement
            $table->string('subject');
            $table->longText('body_html');
            $table->string('sent_by')->nullable();
            $table->string('campaign_id')->nullable();
            $table->boolean('include_newsletter_subscribers')->default(true);
            $table->boolean('include_donors')->default(true);
            $table->unsignedInteger('recipients_count')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->text('errors_json')->nullable();
            $table->timestamps();

            $table->foreign('sent_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('campaign_id')->references('id')->on('campaigns')->nullOnDelete();
            $table->index('type');
            $table->index('sent_by');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('email_logs');
    }
}
