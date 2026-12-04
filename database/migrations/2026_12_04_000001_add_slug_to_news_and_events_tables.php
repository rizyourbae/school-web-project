<?php

use App\Models\Event;
use App\Models\News;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        DB::table('news')
            ->select(['id', 'title'])
            ->orderBy('id')
            ->get()
            ->each(function (object $row): void {
                $slug = News::generateUniqueSlug((string) $row->title, $row->id, 'berita-'.$row->id);
                DB::table('news')->where('id', $row->id)->update(['slug' => $slug]);
            });

        DB::table('events')
            ->select(['id', 'title'])
            ->orderBy('id')
            ->get()
            ->each(function (object $row): void {
                $slug = Event::generateUniqueSlug((string) $row->title, $row->id, 'kegiatan-'.$row->id);
                DB::table('events')->where('id', $row->id)->update(['slug' => $slug]);
            });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
