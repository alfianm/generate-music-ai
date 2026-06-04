<?php

namespace App\Http\Controllers;

use App\Models\AiSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AiSettingController extends Controller
{
    public function index()
    {
        $setting = Auth::user()->getAiSetting();
        $textProviders = AiSetting::textProviders();
        $musicProviders = AiSetting::musicProviders();
        $imageProviders = AiSetting::imageProviders();

        return view('ai-settings.index', compact('setting', 'textProviders', 'musicProviders', 'imageProviders'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'text_provider' => ['required', 'string', 'max:50'],
            'text_api_key' => ['nullable', 'string', 'max:500'],
            'text_base_url' => ['required', 'string', 'url:http,https', 'max:500'],
            'text_model' => ['required', 'string', 'max:200'],
            'music_provider' => ['required', 'string', 'max:50'],
            'music_api_key' => ['nullable', 'string', 'max:500'],
            'music_base_url' => ['nullable', 'string', 'max:500'],
            'music_model' => ['nullable', 'string', 'max:200'],
            'image_provider' => ['required', 'string', 'max:50'],
            'image_api_key' => ['nullable', 'string', 'max:500'],
            'image_base_url' => ['nullable', 'string', 'max:500'],
            'image_model' => ['nullable', 'string', 'max:200'],
        ]);

        $setting = Auth::user()->getAiSetting();

        // Only update API keys if a new value is provided (not empty)
        $updateData = [];
        foreach (['text_provider', 'text_base_url', 'text_model', 'music_provider', 'music_base_url', 'music_model', 'image_provider', 'image_base_url', 'image_model'] as $field) {
            if (isset($validated[$field])) {
                $updateData[$field] = $validated[$field];
            }
        }

        // Handle API keys separately - only update if new value provided
        foreach (['text_api_key', 'music_api_key', 'image_api_key'] as $keyField) {
            if (!empty($validated[$keyField])) {
                $updateData[$keyField] = $validated[$keyField];
            }
        }

        $setting->update($updateData);

        return redirect()->route('ai-settings.index')
            ->with('success', 'AI settings saved successfully!');
    }

    /**
     * Test API connection
     */
    public function testConnection(Request $request)
    {
        $type = $request->input('type', 'text'); // text, music, image
        $setting = Auth::user()->getAiSetting();

        // Override with form inputs for testing before saving
        if ($request->filled('provider')) {
            $setting->{$type . '_provider'} = $request->input('provider');
        }
        if ($request->filled('base_url')) {
            $setting->{$type . '_base_url'} = $request->input('base_url');
        }
        if ($request->filled('api_key')) {
            $setting->{$type . '_api_key'} = $request->input('api_key');
        }

        try {
            $result = match ($type) {
                'text' => $this->testTextConnection($setting),
                'image' => $this->testImageConnection($setting),
                'music' => $this->testMusicConnection($setting),
                default => ['success' => false, 'message' => 'Unknown provider type.'],
            };

            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage(),
            ]);
        }
    }

    protected function testTextConnection(AiSetting $setting): array
    {
        if (empty($setting->text_api_key) && $setting->text_provider !== 'ollama' && $setting->text_provider !== 'lmstudio') {
            return ['success' => false, 'message' => 'API key is required.'];
        }

        $headers = ['Content-Type' => 'application/json'];
        if (!empty($setting->text_api_key)) {
            $headers['Authorization'] = 'Bearer ' . $setting->text_api_key;
        }

        $response = Http::withHeaders($headers)
            ->timeout(15)
            ->get(rtrim($setting->text_base_url, '/') . '/models');

        if ($response->successful()) {
            $models = $response->json('data', []);
            $modelNames = array_slice(array_column($models, 'id'), 0, 5);
            return [
                'success' => true,
                'message' => 'Connected! Available models: ' . implode(', ', $modelNames),
            ];
        }

        return ['success' => false, 'message' => 'HTTP ' . $response->status() . ': ' . $response->body()];
    }

    protected function testImageConnection(AiSetting $setting): array
    {
        if ($setting->image_provider === 'mock') {
            return ['success' => true, 'message' => 'Mock provider is active.'];
        }

        if (empty($setting->image_api_key)) {
            return ['success' => false, 'message' => 'API key is required.'];
        }

        // For OpenAI-compatible proxies, we can check the /models endpoint
        $response = Http::withHeaders(['Authorization' => 'Bearer ' . $setting->image_api_key])
            ->timeout(15)
            ->get(rtrim($setting->image_base_url, '/') . '/models');

        if ($response->successful()) {
            return ['success' => true, 'message' => 'Connected to image provider API!'];
        }

        // If /models fails, just verify the API key exists as a basic check
        return ['success' => false, 'message' => 'Connection failed: HTTP ' . $response->status()];
    }

    protected function testMusicConnection(AiSetting $setting): array
    {
        if ($setting->music_provider === 'mock') {
            return ['success' => true, 'message' => 'Mock provider is active.'];
        }

        if (empty($setting->music_api_key)) {
            return ['success' => false, 'message' => 'API key is required.'];
        }

        // Similar check for music provider
        $response = Http::withHeaders(['Authorization' => 'Bearer ' . $setting->music_api_key])
            ->timeout(15)
            ->get(rtrim($setting->music_base_url, '/') . '/models');

        if ($response->successful()) {
            return ['success' => true, 'message' => 'Connected to music provider API!'];
        }

        return ['success' => false, 'message' => 'Connection failed: HTTP ' . $response->status()];
    }
}
