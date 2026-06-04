<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiSetting extends Model
{
    protected $fillable = [
        'user_id',
        'text_provider',
        'text_api_key',
        'text_base_url',
        'text_model',
        'music_provider',
        'music_api_key',
        'music_base_url',
        'music_model',
        'image_provider',
        'image_api_key',
        'image_base_url',
        'image_model',
        'is_active',
    ];

    protected $casts = [
        'text_api_key' => 'encrypted',
        'music_api_key' => 'encrypted',
        'image_api_key' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Available text/LLM providers (OpenAI-compatible)
     */
    public static function textProviders(): array
    {
        return [
            'openai' => ['name' => 'OpenAI', 'url' => 'https://api.openai.com/v1', 'models' => ['gpt-4o', 'gpt-4o-mini', 'gpt-4.1', 'gpt-4.1-mini', 'gpt-4.1-nano', 'o3-mini']],
            'groq' => ['name' => 'Groq', 'url' => 'https://api.groq.com/openai/v1', 'models' => ['llama-3.3-70b-versatile', 'llama-3.1-8b-instant', 'mixtral-8x7b-32768', 'gemma2-9b-it']],
            'together' => ['name' => 'Together AI', 'url' => 'https://api.together.xyz/v1', 'models' => ['meta-llama/Llama-3.3-70B-Instruct-Turbo', 'meta-llama/Llama-3.1-8B-Instruct-Turbo', 'Qwen/Qwen2.5-72B-Instruct-Turbo']],
            'openrouter' => ['name' => 'OpenRouter', 'url' => 'https://openrouter.ai/api/v1', 'models' => ['openai/gpt-4o', 'anthropic/claude-3.5-sonnet', 'google/gemini-2.5-pro', 'meta-llama/llama-3.3-70b-instruct']],
            'gemini' => ['name' => 'Google Gemini', 'url' => 'https://generativelanguage.googleapis.com/v1beta/openai', 'models' => ['gemini-2.5-flash', 'gemini-2.5-pro', 'gemini-2.0-flash']],
            'deepseek' => ['name' => 'DeepSeek', 'url' => 'https://api.deepseek.com/v1', 'models' => ['deepseek-chat', 'deepseek-reasoner']],
            'enowx' => ['name' => 'EnowxAI Proxy', 'url' => 'http://localhost:1430/v1', 'models' => ['claude-haiku-4.5', 'claude-3.5-sonnet', 'gpt-4o']],
            'ollama' => ['name' => 'Ollama (Local)', 'url' => 'http://localhost:11434/v1', 'models' => ['llama3.2', 'mistral', 'qwen2.5', 'gemma2']],
            'lmstudio' => ['name' => 'LM Studio (Local)', 'url' => 'http://localhost:1234/v1', 'models' => ['local-model']],
            'custom' => ['name' => 'Custom OpenAI-Compatible', 'url' => '', 'models' => ['custom-model']],
        ];
    }

    /**
     * Available music generation providers
     */
    public static function musicProviders(): array
    {
        return [
            'mock' => ['name' => 'Mock (Testing)', 'url' => '', 'models' => ['mock-v1']],
            'suno' => ['name' => 'Suno AI', 'url' => 'https://api.suno.ai/v1', 'models' => ['suno-v4', 'suno-v3.5']],
            'udio' => ['name' => 'Udio', 'url' => 'https://api.udio.com/v1', 'models' => ['udio-v1.5']],
            'custom' => ['name' => 'Custom API', 'url' => '', 'models' => ['custom-model']],
        ];
    }

    /**
     * Available image generation providers
     */
    public static function imageProviders(): array
    {
        return [
            'openai' => ['name' => 'OpenAI DALL-E', 'url' => 'https://api.openai.com/v1', 'models' => ['dall-e-3', 'dall-e-2', 'gpt-image-1']],
            'stability' => ['name' => 'Stability AI', 'url' => 'https://api.stability.ai/v1', 'models' => ['stable-diffusion-xl-1024-v1-0', 'sd3-medium']],
            'replicate' => ['name' => 'Replicate', 'url' => 'https://api.replicate.com/v1', 'models' => ['flux-1.1-pro', 'flux-schnell']],
            'together' => ['name' => 'Together AI', 'url' => 'https://api.together.xyz/v1', 'models' => ['black-forest-labs/FLUX.1.1-pro', 'stabilityai/stable-diffusion-xl-base-1.0']],
            'gemini' => ['name' => 'Google Gemini Imagen', 'url' => 'https://generativelanguage.googleapis.com/v1beta/openai', 'models' => ['gemini-2.0-flash', 'imagen-3.0-generate-002']],
            'mock' => ['name' => 'Mock (Testing)', 'url' => '', 'models' => ['mock-v1']],
            'custom' => ['name' => 'Custom API', 'url' => '', 'models' => ['custom-model']],
        ];
    }

    /**
     * Mask API key for display
     */
    public function getMaskedTextApiKeyAttribute(): string
    {
        return $this->maskKey($this->text_api_key);
    }

    public function getMaskedMusicApiKeyAttribute(): string
    {
        return $this->maskKey($this->music_api_key);
    }

    public function getMaskedImageApiKeyAttribute(): string
    {
        return $this->maskKey($this->image_api_key);
    }

    protected function maskKey(?string $key): string
    {
        if (empty($key)) return '';
        if (strlen($key) <= 8) return str_repeat('•', strlen($key));
        return substr($key, 0, 4) . str_repeat('•', strlen($key) - 8) . substr($key, -4);
    }
}
