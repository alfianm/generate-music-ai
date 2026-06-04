<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('status')->default('pending');

            $table->string('zip_disk')->nullable();
            $table->string('zip_path')->nullable();
            $table->unsignedBigInteger('zip_size')->nullable();

            $table->string('mp3_path')->nullable();
            $table->string('wav_path')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('video_path')->nullable();

            $table->json('manifest')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exports');
    }
};
