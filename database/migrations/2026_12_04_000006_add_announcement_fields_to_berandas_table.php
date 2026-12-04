<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berandas', function (Blueprint $table): void {
            $table->boolean('announcement_active')->default(false)->after('nilai_depan');
            $table->string('announcement_title')->nullable()->after('announcement_active');
            $table->string('announcement_text', 400)->nullable()->after('announcement_title');
            $table->string('announcement_url')->nullable()->after('announcement_text');
            $table->string('announcement_label', 80)->nullable()->after('announcement_url');
        });
    }

    public function down(): void
    {
        Schema::table('berandas', function (Blueprint $table): void {
            $table->dropColumn([
                'announcement_active',
                'announcement_title',
                'announcement_text',
                'announcement_url',
                'announcement_label',
            ]);
        });
    }
};
