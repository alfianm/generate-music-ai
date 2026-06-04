<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Export extends Model
{
    protected $fillable = [
        'project_id',
        'status',
        'zip_disk',
        'zip_path',
        'zip_size',
        'mp3_path',
        'wav_path',
        'thumbnail_path',
        'video_path',
        'manifest',
        'error_message',
    ];

    protected $casts = [
        'manifest' => 'array',
        'zip_size' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
