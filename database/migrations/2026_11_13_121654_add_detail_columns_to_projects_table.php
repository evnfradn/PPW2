<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('short_description')->nullable()->after('slug');
            $table->date('project_date')->nullable()->after('status');
            $table->boolean('is_featured')->default(false)->after('project_date');
            $table->string('repository_url')->nullable()->after('project_url');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'name',
                'slug',
                'short_description',
                'project_date',
                'is_featured',
                'repository_url',
            ]);
        });
    }
};
