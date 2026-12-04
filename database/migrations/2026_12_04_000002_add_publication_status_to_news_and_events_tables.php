<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table): void {
            $table->string('status', 20)->default('published')->after('category')->index();
            $table->timestamp('published_at')->nullable()->after('status')->index();
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->string('status', 20)->default('published')->after('location')->index();
            $table->timestamp('published_at')->nullable()->after('status')->index();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropIndex(['published_at']);
            $table->dropColumn(['status', 'published_at']);
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropIndex(['published_at']);
            $table->dropColumn(['status', 'published_at']);
        });
    }
};
