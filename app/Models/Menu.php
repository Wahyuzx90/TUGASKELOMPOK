<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_ko',
        'description',
        'category',
        'price',
        'emoji',
        'image',          // ← kolom foto
        'bg_class',
        'is_available',
        'is_featured',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
        'price'        => 'integer',
    ];

    // ── Accessor: URL lengkap foto ──
    // Gunakan: $menu->image_url → langsung dapat URL siap pakai di blade/JS
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('images/menu/' . $this->image);
        }
        return ''; // kosong → blade akan tampilkan emoji fallback
    }

    // ── Scope: hanya menu yang tersedia ──
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    // ── Scope: menu unggulan ──
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ── Scope: filter per kategori ──
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}