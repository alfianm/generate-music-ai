<?php

namespace App\Providers;

use App\Services\AI\Image\ImageProviderInterface;
use App\Services\AI\Image\MockImageProvider;
use App\Services\AI\Image\OpenAICompatibleImageProvider;
use App\Services\AI\Music\MockMusicProvider;
use App\Services\AI\Music\OpenAICompatibleMusicProvider;
use App\Services\AI\Music\MusicProviderInterface;
use App\Services\AI\Text\MockTextProvider;
use App\Services\AI\Text\OpenAICompatibleTextProvider;
use App\Services\AI\Text\TextProviderInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Text provider
        $this->app->bind(TextProviderInterface::class, function () {
            return new OpenAICompatibleTextProvider();
        });

        // Image provider
        $this->app->bind(ImageProviderInterface::class, function () {
            return new OpenAICompatibleImageProvider();
        });

        // Music provider
        $this->app->bind(MusicProviderInterface::class, function () {
            return new OpenAICompatibleMusicProvider();
        });
    }
}
