<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extracurriculars', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('category', 80)->index();
            $table->string('coach')->nullable();
            $table->string('schedule')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('student_name')->nullable();
            $table->string('level', 50)->index();
            $table->string('rank', 80)->nullable();
            $table->unsignedSmallInteger('year')->index();
            $table->string('organizer')->nullable();
            $table->string('category', 80)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('extracurriculars');
    }
};
