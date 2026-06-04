<?php

namespace App\Services\AI\Text;

class TextGenerationResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $text = null,
        public readonly ?array $metadata = [],
        public readonly ?string $errorMessage = null,
    ) {}
}
