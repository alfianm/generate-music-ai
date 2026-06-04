<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('license_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->foreignId('music_generation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('thumbnail_generation_id')->nullable()->constrained()->nullOnDelete();

            $table->string('asset_type');
            $table->string('provider')->nullable();
            $table->string('model')->nullable();

            $table->longText('prompt')->nullable();
            $table->longText('negative_prompt')->nullable();

            $table->string('license_type')->nullable();
            $table->boolean('commercial_use_allowed')->default(false);
            $table->text('license_snapshot')->nullable();

            $table->string('asset_hash')->nullable();
            $table->timestamp('generated_at')->nullable();

            $table->json('raw_metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_ledgers');
    }
};
