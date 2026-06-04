<?php

namespace App\Services\AI\Text;

interface TextProviderInterface
{
    public function generate(array $payload): TextGenerationResult;
}
