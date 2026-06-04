<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Text/LLM Provider (OpenAI-compatible)
            $table->string('text_provider')->default('openai'); // openai, groq, together, openrouter, ollama, gemini, custom
            $table->text('text_api_key')->nullable(); // encrypted
            $table->string('text_base_url')->default('https://api.openai.com/v1');
            $table->string('text_model')->default('gpt-4o-mini');

            // Music Provider
            $table->string('music_provider')->default('mock'); // suno, udio, mock
            $table->text('music_api_key')->nullable(); // encrypted
            $table->string('music_base_url')->nullable();
            $table->string('music_model')->nullable();

            // Image Provider (OpenAI-compatible for DALL-E, or custom)
            $table->string('image_provider')->default('openai'); // openai, stability, flux, replicate, mock
            $table->text('image_api_key')->nullable(); // encrypted
            $table->string('image_base_url')->default('https://api.openai.com/v1');
            $table->string('image_model')->default('dall-e-3');

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
    }
};
