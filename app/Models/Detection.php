<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Tambahan untuk mengatasi error P1132

class Detection extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'category',
        'confidence',
        'bbox',
        'image_path',
    ];

    protected $casts = [
        'confidence' => 'float',
    ];

    /**
     * URL gambar siap pakai (mendukung path storage lokal, URL absolut, maupun inline data URI di Vercel).
     */
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image_path;
        if (!$path) {
            return null;
        }

        if (
            str_starts_with($path, 'data:')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
        ) {
            return $path;
        }

        return '/storage/' . ltrim($path, '/');
    }

    /**
     * Scope for B3 detections.
     */
    public function scopeB3(Builder $query)
    {
        return $query->where('category', 'B3');
    }

    /**
     * Scope for Non-B3 detections.
     */
    public function scopeNonB3(Builder $query)
    {
        return $query->where('category', 'Non-B3');
    }
}