<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityCheck extends Model
{
    protected $fillable = [
        'project_id',
        'music_generation_id',
        'thumbnail_generation_id',
        'metadata_generation_id',
        'overall_score',
        'originality_score',
        'repetition_score',
        'audio_artifact_score',
        'dynamic_range_score',
        'loop_smoothness_score',
        'thumbnail_uniqueness_score',
        'metadata_spam_score',
        'checklist',
        'warnings',
        'recommendations',
        'passed',
    ];

    protected $casts = [
        'checklist' => 'array',
        'warnings' => 'array',
        'recommendations' => 'array',
        'overall_score' => 'decimal:2',
        'originality_score' => 'decimal:2',
        'repetition_score' => 'decimal:2',
        'audio_artifact_score' => 'decimal:2',
        'dynamic_range_score' => 'decimal:2',
        'loop_smoothness_score' => 'decimal:2',
        'thumbnail_uniqueness_score' => 'decimal:2',
        'metadata_spam_score' => 'decimal:2',
        'passed' => 'boolean',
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

    public function metadataGeneration(): BelongsTo
    {
        return $this->belongsTo(MetadataGeneration::class);
    }
}
