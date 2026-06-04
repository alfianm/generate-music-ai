<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->foreignId('music_generation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('thumbnail_generation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('metadata_generation_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('overall_score', 5, 2)->nullable();

            $table->decimal('originality_score', 5, 2)->nullable();
            $table->decimal('repetition_score', 5, 2)->nullable();
            $table->decimal('audio_artifact_score', 5, 2)->nullable();
            $table->decimal('dynamic_range_score', 5, 2)->nullable();
            $table->decimal('loop_smoothness_score', 5, 2)->nullable();
            $table->decimal('thumbnail_uniqueness_score', 5, 2)->nullable();
            $table->decimal('metadata_spam_score', 5, 2)->nullable();

            $table->json('checklist')->nullable();
            $table->json('warnings')->nullable();
            $table->json('recommendations')->nullable();

            $table->boolean('passed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_checks');
    }
};
