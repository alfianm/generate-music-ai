<?php

namespace App\Services\AI\Image;

class ImageGenerationResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $imagePath = null,
        public readonly ?string $mimeType = null,
        public readonly ?int $size = null,
        public readonly ?array $metadata = [],
        public readonly ?string $errorMessage = null,
    ) {}
}
