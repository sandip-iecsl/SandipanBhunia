<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->json('light_tokens');
            $table->json('dark_tokens');
            $table->json('shared_tokens')->nullable();
            $table->json('module_styles')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('layout_variant')->default('grid-3');
            $table->json('style_overrides')->nullable();
            $table->timestamps();
        });

        foreach (['projects', 'upcoming_projects', 'skills', 'qa_achievements'] as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'ui_config')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->json('ui_config')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['projects', 'upcoming_projects', 'skills', 'qa_achievements'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'ui_config')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('ui_config');
                });
            }
        }
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('themes');
    }
};
