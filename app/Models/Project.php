<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'status',
        'genre',
        'mood',
        'duration_seconds',
        'bpm',
        'musical_key',
        'instruments',
        'use_case',
        'creative_brief',
        'negative_prompt',
        'channel_identity_snapshot',
    ];

    protected $casts = [
        'instruments' => 'array',
        'channel_identity_snapshot' => 'array',
        'duration_seconds' => 'integer',
        'bpm' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title) . '-' . Str::random(6);
            }
        });
    }

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_BRIEF_READY = 'brief_ready';
    const STATUS_GENERATING_MUSIC = 'generating_music';
    const STATUS_MUSIC_READY = 'music_ready';
    const STATUS_GENERATING_THUMBNAIL = 'generating_thumbnail';
    const STATUS_THUMBNAIL_READY = 'thumbnail_ready';
    const STATUS_METADATA_READY = 'metadata_ready';
    const STATUS_REVIEW_REQUIRED = 'review_required';
    const STATUS_READY_TO_EXPORT = 'ready_to_export';
    const STATUS_EXPORTING = 'exporting';
    const STATUS_EXPORTED = 'exported';
    const STATUS_FAILED = 'failed';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function musicGenerations(): HasMany
    {
        return $this->hasMany(MusicGeneration::class);
    }

    public function thumbnailGenerations(): HasMany
    {
        return $this->hasMany(ThumbnailGeneration::class);
    }

    public function metadataGenerations(): HasMany
    {
        return $this->hasMany(MetadataGeneration::class);
    }

    public function qualityChecks(): HasMany
    {
        return $this->hasMany(QualityCheck::class);
    }

    public function licenseLedgers(): HasMany
    {
        return $this->hasMany(LicenseLedger::class);
    }

    public function exports(): HasMany
    {
        return $this->hasMany(Export::class);
    }

    public function selectedMusic(): HasOne
    {
        return $this->hasOne(MusicGeneration::class)->where('is_selected', true);
    }

    public function selectedThumbnail(): HasOne
    {
        return $this->hasOne(ThumbnailGeneration::class)->where('is_selected', true);
    }

    public function selectedMetadata(): HasOne
    {
        return $this->hasOne(MetadataGeneration::class)->where('is_selected', true);
    }

    public function latestQualityCheck(): HasOne
    {
        return $this->hasOne(QualityCheck::class)->latestOfMany();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_BRIEF_READY => 'Brief Ready',
            self::STATUS_GENERATING_MUSIC => 'Generating Music',
            self::STATUS_MUSIC_READY => 'Music Ready',
            self::STATUS_GENERATING_THUMBNAIL => 'Generating Thumbnail',
            self::STATUS_THUMBNAIL_READY => 'Thumbnail Ready',
            self::STATUS_METADATA_READY => 'Metadata Ready',
            self::STATUS_REVIEW_REQUIRED => 'Review Required',
            self::STATUS_READY_TO_EXPORT => 'Ready to Export',
            self::STATUS_EXPORTING => 'Exporting',
            self::STATUS_EXPORTED => 'Exported',
            self::STATUS_FAILED => 'Failed',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'secondary',
            self::STATUS_BRIEF_READY, self::STATUS_MUSIC_READY, self::STATUS_THUMBNAIL_READY, self::STATUS_METADATA_READY => 'info',
            self::STATUS_GENERATING_MUSIC, self::STATUS_GENERATING_THUMBNAIL, self::STATUS_EXPORTING => 'warning',
            self::STATUS_REVIEW_REQUIRED => 'primary',
            self::STATUS_READY_TO_EXPORT => 'success',
            self::STATUS_EXPORTED => 'success',
            self::STATUS_FAILED => 'danger',
            default => 'secondary',
        };
    }
}
