<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamMembersTable extends Migration
{
    public function up()
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('full_name_en');
            $table->string('full_name_ar');
            $table->text('description_en');
            $table->text('description_ar');
            $table->string('role_en')->nullable();
            $table->string('role_ar')->nullable();
            $table->enum('member_type', ['CORE_TEAM', 'VOLUNTEER'])->default('CORE_TEAM');
            $table->string('type_en');
            $table->string('type_ar');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_members');
    }
}
