<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('music_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('provider')->nullable();
            $table->string('model')->nullable();

            $table->longText('prompt');
            $table->longText('negative_prompt')->nullable();

            $table->string('status')->default('pending');

            $table->integer('duration_seconds')->nullable();
            $table->integer('bpm')->nullable();
            $table->string('musical_key')->nullable();

            $table->string('audio_disk')->nullable();
            $table->string('audio_path')->nullable();
            $table->string('audio_mime')->nullable();
            $table->unsignedBigInteger('audio_size')->nullable();

            $table->string('waveform_disk')->nullable();
            $table->string('waveform_path')->nullable();

            $table->json('analysis')->nullable();
            $table->decimal('quality_score', 5, 2)->nullable();

            $table->boolean('is_selected')->default(false);

            $table->json('provider_response')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_generations');
    }
};
