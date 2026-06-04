<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('channel_identities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('channel_name');
            $table->string('brand_style')->nullable();

            $table->json('preferred_genres')->nullable();
            $table->json('preferred_moods')->nullable();
            $table->json('color_palette')->nullable();
            $table->json('thumbnail_style_rules')->nullable();

            $table->text('description_template')->nullable();
            $table->string('title_format')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channel_identities');
    }
};
