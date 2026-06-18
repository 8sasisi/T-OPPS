<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HealthEducationContent extends Model
{
    protected $fillable = [
        'title',
        'category',
        'summary',
        'body',
        'image_path',
        'is_published',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    public function getSafeBodyHtmlAttribute(): string
    {
        $html = $this->body ?? '';

        $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $html) ?? $html;
        $html = strip_tags($html, '<p><br><strong><b><em><i><ul><ol><li><a><blockquote><h1><h2><h3><h4><h5><h6>');

        if (! preg_match('/<(p|br|ul|ol|li|blockquote|h[1-6]|a)\b/i', $html)) {
            return nl2br(e($html));
        }

        return $html;
    }
}
