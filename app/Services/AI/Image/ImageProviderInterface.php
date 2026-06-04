<?php

namespace App\Services\AI\Image;

interface ImageProviderInterface
{
    public function generate(array $payload): ImageGenerationResult;
}
