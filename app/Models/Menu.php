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
