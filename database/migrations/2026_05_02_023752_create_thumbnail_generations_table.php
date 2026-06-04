<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thumbnail_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('provider')->nullable();
            $table->string('model')->nullable();

            $table->longText('prompt');
            $table->string('style')->nullable();

            $table->string('status')->default('pending');

            $table->string('image_disk')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_mime')->nullable();
            $table->unsignedBigInteger('image_size')->nullable();

            $table->decimal('quality_score', 5, 2)->nullable();

            $table->boolean('is_selected')->default(false);

            $table->json('provider_response')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thumbnail_generations');
    }
};
