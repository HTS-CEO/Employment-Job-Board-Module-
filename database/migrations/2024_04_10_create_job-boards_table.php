<?php

namespace Plugins\JobBoard\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('job_boards', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->text('location');
            $table->enum('status', ['draft', 'pending','published','open'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_boards');
    }
};