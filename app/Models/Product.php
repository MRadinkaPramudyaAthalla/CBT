<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const SIZE_OPTIONS = ['S', 'M', 'L', 'XL'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke kategori produk.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke riwayat stok produk.
     */
    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class)->latest();
    }

    public function hasSizeOptions(): bool
    {
        return $this->slug === 'batik-resmi-smk-wikrama-bogor-lengan-panjang';
    }

    /**
     * Format harga ke Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /**
     * Ambil URL gambar produk yang siap ditampilkan.
     */
    public function getImageUrlAttribute(): string
    {
        if (! empty($this->image) && str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        if (! empty($this->image) && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        if (! empty($this->image) && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }

        return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80';
    }
}

