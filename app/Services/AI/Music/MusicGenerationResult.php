<?php

namespace App\Services\AI\Music;

class MusicGenerationResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $audioPath = null,
        public readonly ?string $mimeType = null,
        public readonly ?int $size = null,
        public readonly ?array $metadata = [],
        public readonly ?string $errorMessage = null,
    ) {}
}
