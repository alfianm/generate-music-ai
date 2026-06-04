@extends('layouts.app')
@section('title', 'AI Providers — MoodTrack Studio')
@section('page-title', 'AI Providers')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-cpu me-2" style="color: var(--mt-primary);"></i>AI Provider Settings</h1>
    <p>Configure your AI API keys and choose which providers to use for each feature.</p>
</div>

<form action="{{ route('ai-settings.update') }}" method="POST" id="aiSettingsForm">
    @csrf @method('PUT')

    <div class="row g-4">
        {{-- Text / LLM Provider --}}
        <div class="col-12 animate-fade-in animate-delay-1">
            <div class="mt-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2"
                                  style="width:32px;height:32px;background:linear-gradient(135deg, rgba(124,58,237,0.2), rgba(6,182,212,0.2));">
                                <i class="bi bi-chat-dots" style="color: var(--mt-accent);"></i>
                            </span>
                            Text / LLM Provider
                        </h6>
                        <button type="button" class="btn btn-sm btn-mt-glass" onclick="testConnection('text')">
                            <i class="bi bi-lightning-charge me-1"></i> Test Connection
                        </button>
                    </div>
                    <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">
                        Used for creative brief generation, YouTube metadata, and content descriptions. Supports any <strong>OpenAI-compatible</strong> API.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Provider</label>
                            <select name="text_provider" id="text_provider" class="form-select" onchange="updateProviderDefaults('text')">
                                @foreach($textProviders as $key => $provider)
                                    <option value="{{ $key }}"
                                            data-url="{{ $provider['url'] }}"
                                            data-models="{{ implode(',', $provider['models']) }}"
                                            {{ $setting->text_provider === $key ? 'selected' : '' }}>
                                        {{ $provider['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">API Key</label>
                            <div class="input-group">
                                <input type="password" name="text_api_key" id="text_api_key" class="form-control"
                                       placeholder="{{ $setting->masked_text_api_key ?: 'sk-...' }}">
                                <button type="button" class="btn btn-mt-glass" onclick="togglePasswordVisibility('text_api_key')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($setting->text_api_key)
                                <small style="color: #10b981;"><i class="bi bi-check-circle me-1"></i>Key saved</small>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Base URL</label>
                            <input type="url" name="text_base_url" id="text_base_url" class="form-control"
                                   value="{{ $setting->text_base_url }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Model</label>
                            <input type="text" name="text_model" id="text_model" class="form-control"
                                   value="{{ $setting->text_model }}" list="text_model_list">
                            <datalist id="text_model_list">
                                @foreach($textProviders[$setting->text_provider]['models'] ?? [] as $model)
                                    <option value="{{ $model }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div id="text_test_result" class="mt-3" style="display:none;"></div>
                </div>
            </div>
        </div>

        {{-- Image Provider --}}
        <div class="col-12 animate-fade-in animate-delay-2">
            <div class="mt-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2"
                                  style="width:32px;height:32px;background:linear-gradient(135deg, rgba(16,185,129,0.2), rgba(6,182,212,0.2));">
                                <i class="bi bi-image" style="color: #10b981;"></i>
                            </span>
                            Image Provider
                        </h6>
                        <button type="button" class="btn btn-sm btn-mt-glass" onclick="testConnection('image')">
                            <i class="bi bi-lightning-charge me-1"></i> Test Connection
                        </button>
                    </div>
                    <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">
                        Used for YouTube thumbnail generation. Supports DALL-E, Stability AI, Flux, and other image APIs.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Provider</label>
                            <select name="image_provider" id="image_provider" class="form-select" onchange="updateProviderDefaults('image')">
                                @foreach($imageProviders as $key => $provider)
                                    <option value="{{ $key }}"
                                            data-url="{{ $provider['url'] }}"
                                            data-models="{{ implode(',', $provider['models']) }}"
                                            {{ $setting->image_provider === $key ? 'selected' : '' }}>
                                        {{ $provider['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">API Key</label>
                            <div class="input-group">
                                <input type="password" name="image_api_key" id="image_api_key" class="form-control"
                                       placeholder="{{ $setting->masked_image_api_key ?: 'sk-...' }}">
                                <button type="button" class="btn btn-mt-glass" onclick="togglePasswordVisibility('image_api_key')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($setting->image_api_key)
                                <small style="color: #10b981;"><i class="bi bi-check-circle me-1"></i>Key saved</small>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Base URL</label>
                            <input type="url" name="image_base_url" id="image_base_url" class="form-control"
                                   value="{{ $setting->image_base_url }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Model</label>
                            <input type="text" name="image_model" id="image_model" class="form-control"
                                   value="{{ $setting->image_model }}" list="image_model_list">
                            <datalist id="image_model_list">
                                @foreach($imageProviders[$setting->image_provider]['models'] ?? [] as $model)
                                    <option value="{{ $model }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div id="image_test_result" class="mt-3" style="display:none;"></div>
                </div>
            </div>
        </div>

        {{-- Music Provider --}}
        <div class="col-12 animate-fade-in animate-delay-3">
            <div class="mt-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2"
                                  style="width:32px;height:32px;background:linear-gradient(135deg, rgba(245,158,11,0.2), rgba(239,68,68,0.2));">
                                <i class="bi bi-music-note-beamed" style="color: #f59e0b;"></i>
                            </span>
                            Music Provider
                        </h6>
                        <button type="button" class="btn btn-sm btn-mt-glass" onclick="testConnection('music')">
                            <i class="bi bi-lightning-charge me-1"></i> Test Connection
                        </button>
                    </div>
                    <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">
                        Used for AI music generation. Supports Suno, Udio, and custom music APIs.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Provider</label>
                            <select name="music_provider" id="music_provider" class="form-select" onchange="updateProviderDefaults('music')">
                                @foreach($musicProviders as $key => $provider)
                                    <option value="{{ $key }}"
                                            data-url="{{ $provider['url'] }}"
                                            data-models="{{ implode(',', $provider['models']) }}"
                                            {{ $setting->music_provider === $key ? 'selected' : '' }}>
                                        {{ $provider['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">API Key</label>
                            <div class="input-group">
                                <input type="password" name="music_api_key" id="music_api_key" class="form-control"
                                       placeholder="{{ $setting->masked_music_api_key ?: 'API key...' }}">
                                <button type="button" class="btn btn-mt-glass" onclick="togglePasswordVisibility('music_api_key')">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($setting->music_api_key)
                                <small style="color: #10b981;"><i class="bi bi-check-circle me-1"></i>Key saved</small>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Base URL</label>
                            <input type="url" name="music_base_url" id="music_base_url" class="form-control"
                                   value="{{ $setting->music_base_url }}" placeholder="https://api.suno.ai/v1">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Model</label>
                            <input type="text" name="music_model" id="music_model" class="form-control"
                                   value="{{ $setting->music_model }}" list="music_model_list">
                            <datalist id="music_model_list">
                                @foreach($musicProviders[$setting->music_provider]['models'] ?? [] as $model)
                                    <option value="{{ $model }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div id="music_test_result" class="mt-3" style="display:none;"></div>

                    @if($setting->music_provider === 'mock')
                        <div class="mt-3 p-3 rounded-3" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2);">
                            <small style="color: #fbbf24;">
                                <i class="bi bi-info-circle me-1"></i>
                                Music generation is currently using mock data. Connect a music provider (Suno/Udio) to generate real AI music.
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Provider Presets --}}
    <div class="mt-card mt-4 animate-fade-in animate-delay-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="bi bi-bookmarks me-2" style="color: var(--mt-accent);"></i>Quick Presets</h6>
            <p style="color: rgba(255,255,255,0.4); font-size: 0.85rem;">Click a preset to auto-fill the provider settings. You still need to enter your API key.</p>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('openai')">
                    <i class="bi bi-stars me-1"></i> OpenAI (GPT + DALL-E)
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('gemini')">
                    <i class="bi bi-google me-1"></i> Google Gemini
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('groq')">
                    <i class="bi bi-lightning me-1"></i> Groq (Free Tier)
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('together')">
                    <i class="bi bi-diagram-3 me-1"></i> Together AI
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('openrouter')">
                    <i class="bi bi-signpost-split me-1"></i> OpenRouter
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('deepseek')">
                    <i class="bi bi-search me-1"></i> DeepSeek
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('enowx')">
                    <i class="bi bi-router me-1"></i> EnowxAI Proxy
                </button>
                <button type="button" class="btn btn-sm btn-mt-glass" onclick="applyPreset('ollama')">
                    <i class="bi bi-pc-display me-1"></i> Ollama (Local)
                </button>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-3">
        <button type="submit" class="btn btn-mt-primary px-4 py-2">
            <i class="bi bi-check-lg me-1"></i> Save Settings
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const providerData = {
        text: @json($textProviders),
        image: @json($imageProviders),
        music: @json($musicProviders)
    };

    function updateProviderDefaults(type) {
        const select = document.getElementById(type + '_provider');
        const option = select.options[select.selectedIndex];
        const url = option.dataset.url;
        const models = option.dataset.models.split(',');

        document.getElementById(type + '_base_url').value = url;
        document.getElementById(type + '_model').value = models[0] || '';

        // Update datalist
        const datalist = document.getElementById(type + '_model_list');
        datalist.innerHTML = '';
        models.forEach(m => {
            const opt = document.createElement('option');
            opt.value = m;
            datalist.appendChild(opt);
        });
    }

    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        field.type = field.type === 'password' ? 'text' : 'password';
    }

    function testConnection(type) {
        const btn = event.currentTarget;
        const originalHtml = btn.innerHTML;
        const resultDiv = document.getElementById(type + '_test_result');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Testing...';
        
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = '<div class="p-2 rounded-3" style="background: rgba(124,58,237,0.08);"><i class="bi bi-hourglass-split me-1"></i> Requesting API...</div>';

        const provider = document.getElementById(type + '_provider').value;
        const api_key = document.getElementById(type + '_api_key').value;
        const base_url = document.getElementById(type + '_base_url').value;

        fetch('{{ route("ai-settings.test") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ type: type, provider: provider, api_key: api_key, base_url: base_url }),
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            if (data.success) {
                resultDiv.innerHTML = '<div class="p-2 rounded-3" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7;"><i class="bi bi-check-circle-fill me-1"></i> ' + data.message + '</div>';
            } else {
                resultDiv.innerHTML = '<div class="p-2 rounded-3" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5;"><i class="bi bi-x-circle-fill me-1"></i> ' + data.message + '</div>';
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            resultDiv.innerHTML = '<div class="p-2 rounded-3" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5;"><i class="bi bi-x-circle-fill me-1"></i> Connection error: ' + err.message + '</div>';
        });
    }

    function applyPreset(preset) {
        const presets = {
            openai: { text: {provider:'openai', url:'https://api.openai.com/v1', model:'gpt-4o-mini'}, image: {provider:'openai', url:'https://api.openai.com/v1', model:'dall-e-3'} },
            gemini: { text: {provider:'gemini', url:'https://generativelanguage.googleapis.com/v1beta/openai', model:'gemini-2.5-flash'}, image: {provider:'gemini', url:'https://generativelanguage.googleapis.com/v1beta/openai', model:'gemini-2.0-flash'} },
            groq: { text: {provider:'groq', url:'https://api.groq.com/openai/v1', model:'llama-3.3-70b-versatile'} },
            together: { text: {provider:'together', url:'https://api.together.xyz/v1', model:'meta-llama/Llama-3.3-70B-Instruct-Turbo'}, image: {provider:'together', url:'https://api.together.xyz/v1', model:'black-forest-labs/FLUX.1.1-pro'} },
            openrouter: { text: {provider:'openrouter', url:'https://openrouter.ai/api/v1', model:'google/gemini-2.5-pro'} },
            deepseek: { text: {provider:'deepseek', url:'https://api.deepseek.com/v1', model:'deepseek-chat'} },
            enowx: { text: {provider:'enowx', url:'http://localhost:1430/v1', model:'claude-haiku-4.5'} },
            ollama: { text: {provider:'ollama', url:'http://localhost:11434/v1', model:'llama3.2'} },
        };

        const p = presets[preset];
        if (!p) return;

        if (p.text) {
            document.getElementById('text_provider').value = p.text.provider;
            document.getElementById('text_base_url').value = p.text.url;
            document.getElementById('text_model').value = p.text.model;
            updateProviderDefaults('text');
            document.getElementById('text_model').value = p.text.model;
        }
        if (p.image) {
            document.getElementById('image_provider').value = p.image.provider;
            document.getElementById('image_base_url').value = p.image.url;
            document.getElementById('image_model').value = p.image.model;
            updateProviderDefaults('image');
            document.getElementById('image_model').value = p.image.model;
        }
    }
</script>
@endpush
