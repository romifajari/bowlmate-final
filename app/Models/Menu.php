<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'outlet_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_available',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
        'is_available' => 'boolean',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockInItems()
    {
        return $this->hasMany(StockInItem::class);
    }

    // Menu dianggap habis bila stok kosong atau disembunyikan pengelola.
    public function isOutOfStock(): bool
    {
        return ! $this->is_available || $this->stock < 1;
    }

    public function statusLabel(): string
    {
        return $this->isOutOfStock() ? 'Habis' : 'Tersedia';
    }

    public function statusBadgeClass(): string
    {
        return $this->isOutOfStock() ? 'bm-status-done' : 'bm-status-ready';
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Hitung ulang rata-rata rating setiap ada ulasan baru.
    public function recalculateRating(): void
    {
        $count = $this->reviews()->count();
        $avg = $count > 0 ? round((float) $this->reviews()->avg('rating'), 2) : null;

        $this->forceFill([
            'rating_avg' => $avg,
            'rating_count' => $count,
        ])->save();
    }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class);
    }

    // Promo aktif dengan potongan terbesar untuk menu ini.
    public function bestPromotion(): ?Promotion
    {
        if (! $this->relationLoaded('promotions')) {
            $this->load('promotions');
        }

        return $this->promotions
            ->filter(fn (Promotion $promotion) => $promotion->isCurrentlyActive())
            ->sortByDesc(fn (Promotion $promotion) => $promotion->discountFor($this->price))
            ->first();
    }

    public function hasPromotion(): bool
    {
        return $this->bestPromotion() !== null;
    }

    // Potongan harga per porsi dalam rupiah.
    public function discountAmount(): int
    {
        return $this->bestPromotion()?->discountFor($this->price) ?? 0;
    }

    // Harga yang dibayar pelanggan setelah promo.
    public function promoPrice(): int
    {
        return max(0, $this->price - $this->discountAmount());
    }
}
