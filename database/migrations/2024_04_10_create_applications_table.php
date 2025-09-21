<?php

namespace Plugins\JobBoard\Database\Migrations;  // expects Database/Migrations

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id');

            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('photo')->nullable();
            $table->text('availability')->nullable();
            $table->boolean('viewed')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('applications');
    }
};
