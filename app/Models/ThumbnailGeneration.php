<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ThumbnailGeneration extends Model
{
    protected $fillable = [
        'project_id',
        'provider',
        'model',
        'prompt',
        'style',
        'status',
        'image_disk',
        'image_path',
        'image_mime',
        'image_size',
        'quality_score',
        'is_selected',
        'provider_response',
        'error_message',
    ];

    protected $casts = [
        'provider_response' => 'array',
        'quality_score' => 'decimal:2',
        'is_selected' => 'boolean',
        'image_size' => 'integer',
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
