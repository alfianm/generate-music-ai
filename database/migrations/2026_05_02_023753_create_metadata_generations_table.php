<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metadata_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->json('tags')->nullable();
            $table->json('hashtags')->nullable();

            $table->string('status')->default('draft');

            $table->decimal('metadata_score', 5, 2)->nullable();
            $table->json('warnings')->nullable();

            $table->boolean('is_selected')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metadata_generations');
    }
};
