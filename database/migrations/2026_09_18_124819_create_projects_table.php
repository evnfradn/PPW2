<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();
            $table->text('description');
            $table->string('tech_stack');
            $table->string('status')->default('Selesai');
            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('icon')->nullable()->default('WEB');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
