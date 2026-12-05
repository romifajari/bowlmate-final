<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'outlet_id',
        'name',
        'type',
        'value',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'value' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class);
    }

    // Hanya promo yang aktif dan berada di rentang tanggalnya.
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function isCurrentlyActive(): bool
    {
        $now = now();

        return $this->is_active
            && (! $this->starts_at || $this->starts_at->lte($now))
            && (! $this->ends_at || $this->ends_at->gte($now));
    }

    // Potongan harga dalam rupiah untuk satu porsi menu.
    public function discountFor(int $price): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($price * $this->value / 100)
            : $this->value;

        return max(0, min($discount, $price));
    }

    // Potongan sebagai persen, dipakai untuk tampilan promo di menu.
    public function percentFor(int $price): int
    {
        if ($price < 1) {
            return 0;
        }

        return (int) round($this->discountFor($price) / $price * 100);
    }

    public function label(): string
    {
        return $this->type === 'percent'
            ? $this->value.'%'
            : 'Rp '.number_format($this->value, 0, ',', '.');
    }
}
