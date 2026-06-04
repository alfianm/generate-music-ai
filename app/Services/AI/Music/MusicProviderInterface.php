<?php

namespace App\Services\AI\Music;

interface MusicProviderInterface
{
    public function generate(array $payload): MusicGenerationResult;
}
