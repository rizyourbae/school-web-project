<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kkm_profiles')) {
            Schema::create('kkm_profiles', function (Blueprint $table): void {
                $table->id();
                $table->text('sambutan')->nullable();
                $table->boolean('show_sambutan')->default(true);
                $table->text('visi')->nullable();
                $table->text('misi')->nullable();
                $table->boolean('show_visi_misi')->default(true);
                $table->string('gambar_sejarah')->nullable();
                $table->boolean('show_sejarah')->default(true);
                $table->boolean('show_pimpinan')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kkm_timelines')) {
            Schema::create('kkm_timelines', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('kkm_profile_id')->constrained('kkm_profiles')->cascadeOnDelete();
                $table->string('tahun');
                $table->text('deskripsi');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kkm_leaders')) {
            Schema::create('kkm_leaders', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('jabatan');
                $table->string('foto')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kkm_news')) {
            Schema::create('kkm_news', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('author')->nullable();
                $table->string('category')->nullable();
                $table->text('content');
                $table->string('image')->nullable();
                $table->date('date');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('kkm_events')) {
            Schema::create('kkm_events', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('content');
                $table->json('schedule')->nullable();
                $table->string('image')->nullable();
                $table->date('event_date');
                $table->string('event_time')->nullable();
                $table->string('location')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kkm_events');
        Schema::dropIfExists('kkm_news');
        Schema::dropIfExists('kkm_leaders');
        Schema::dropIfExists('kkm_timelines');
        Schema::dropIfExists('kkm_profiles');
    }
};
