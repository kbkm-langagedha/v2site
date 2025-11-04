<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class TradisiLisan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tradisi_lisan';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar',
        'meta_keywords',
        'is_active',
        'published_at',
        'view_count',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
        'meta_keywords' => 'json',
        'view_count' => 'integer'
    ];

    protected $dates = [
        'published_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Get the creator of the tradisi lisan
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the updater of the tradisi lisan
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope for active records
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for published records
     */
    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->where('published_at', '<=', now());
    }

    /**
     * Get the full image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }

        return null;
    }

    /**
     * Get meta keywords as array
     */
    public function getMetaKeywordsArrayAttribute()
    {
        if ($this->meta_keywords && is_string($this->meta_keywords)) {
            $decoded = json_decode($this->meta_keywords, true);
            return is_array($decoded) ? $decoded : [];
        }
        return $this->meta_keywords ?? [];
    }

    /**
     * Get formatted published date
     */
    public function getFormattedPublishedDateAttribute()
    {
        return $this->published_at ? $this->published_at->format('d M Y H:i') : null;
    }

    /**
     * Get excerpt from content
     */
    public function getExcerptAttribute($limit = 150)
    {
        return Str::limit($this->ringkasan ?: strip_tags($this->konten), $limit);
    }

    /**
     * Get reading time estimation
     */
    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->konten));
        $minutes = ceil($wordCount / 200); // Average reading speed
        return $minutes . ' min read';
    }
}
