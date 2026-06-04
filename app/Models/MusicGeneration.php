<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MusicGeneration extends Model
{
    protected $fillable = [
        'project_id',
        'provider',
        'model',
        'prompt',
        'negative_prompt',
        'status',
        'duration_seconds',
        'bpm',
        'musical_key',
        'audio_disk',
        'audio_path',
        'audio_mime',
        'audio_size',
        'waveform_disk',
        'waveform_path',
        'analysis',
        'quality_score',
        'is_selected',
        'provider_response',
        'error_message',
    ];

    protected $casts = [
        'analysis' => 'array',
        'provider_response' => 'array',
        'quality_score' => 'decimal:2',
        'is_selected' => 'boolean',
        'duration_seconds' => 'integer',
        'bpm' => 'integer',
        'audio_size' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function licenseLedger(): HasOne
    {
        return $this->hasOne(LicenseLedger::class);
    }
}
