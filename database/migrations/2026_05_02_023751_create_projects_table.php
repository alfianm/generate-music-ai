<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->string('slug');
            $table->string('status')->default('draft');

            $table->string('genre')->nullable();
            $table->string('mood')->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->integer('bpm')->nullable();
            $table->string('musical_key')->nullable();
            $table->json('instruments')->nullable();
            $table->string('use_case')->nullable();

            $table->text('creative_brief')->nullable();
            $table->text('negative_prompt')->nullable();

            $table->json('channel_identity_snapshot')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
