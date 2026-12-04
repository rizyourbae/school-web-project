<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table): void {
            $table->index(['date', 'category'], 'news_date_category_index');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->index('event_date', 'events_event_date_index');
        });

        Schema::table('teachers', function (Blueprint $table): void {
            $table->index('category', 'teachers_category_index');
        });

        Schema::table('galleries', function (Blueprint $table): void {
            $table->index('category', 'galleries_category_index');
        });

        Schema::table('facilities', function (Blueprint $table): void {
            $table->index('featured_type', 'facilities_featured_type_index');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table): void {
            $table->dropIndex('news_date_category_index');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropIndex('events_event_date_index');
        });

        Schema::table('teachers', function (Blueprint $table): void {
            $table->dropIndex('teachers_category_index');
        });

        Schema::table('galleries', function (Blueprint $table): void {
            $table->dropIndex('galleries_category_index');
        });

        Schema::table('facilities', function (Blueprint $table): void {
            $table->dropIndex('facilities_featured_type_index');
        });
    }
};
