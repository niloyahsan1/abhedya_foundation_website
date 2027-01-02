<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryImage extends Model
{
    use HasFactory, \App\Traits\HasBanglaFields;

    protected $fillable = [
        'gallery_album_id',
        'title',
        'title_bn',
        'image',
        'caption',
        'caption_bn',
        'order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function getImageAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        $value = str_replace('/storage//storage/', '/storage/', $value);
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '/')) {
            return $value;
        }
        $url = \Illuminate\Support\Facades\Storage::url($value);
        return str_replace('/storage//storage/', '/storage/', $url);
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
