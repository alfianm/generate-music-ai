<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenseLedger extends Model
{
    protected $fillable = [
        'project_id',
        'music_generation_id',
        'thumbnail_generation_id',
        'asset_type',
        'provider',
        'model',
        'prompt',
        'negative_prompt',
        'license_type',
        'commercial_use_allowed',
        'license_snapshot',
        'asset_hash',
        'generated_at',
        'raw_metadata',
    ];

    protected $casts = [
        'raw_metadata' => 'array',
        'commercial_use_allowed' => 'boolean',
        'generated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function musicGeneration(): BelongsTo
    {
        return $this->belongsTo(MusicGeneration::class);
    }

    public function thumbnailGeneration(): BelongsTo
    {
        return $this->belongsTo(ThumbnailGeneration::class);
    }
}
