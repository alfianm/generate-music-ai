<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelIdentity extends Model
{
    protected $fillable = [
        'user_id',
        'channel_name',
        'brand_style',
        'preferred_genres',
        'preferred_moods',
        'color_palette',
        'thumbnail_style_rules',
        'description_template',
        'title_format',
    ];

    protected $casts = [
        'preferred_genres' => 'array',
        'preferred_moods' => 'array',
        'color_palette' => 'array',
        'thumbnail_style_rules' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
