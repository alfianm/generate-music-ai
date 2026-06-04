<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MetadataGeneration extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'tags',
        'hashtags',
        'status',
        'metadata_score',
        'warnings',
        'is_selected',
    ];

    protected $casts = [
        'tags' => 'array',
        'hashtags' => 'array',
        'warnings' => 'array',
        'metadata_score' => 'decimal:2',
        'is_selected' => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
