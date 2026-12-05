<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $fillable = ['name', 'address', 'open_hours', 'phone'];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function tables()
    {
        return $this->hasMany(Table::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    // Semua ulasan menu di outlet ini.
    public function reviews()
    {
        return $this->hasManyThrough(Review::class, Menu::class);
    }

    // Rata-rata rating seluruh menu outlet.
    public function ratingAvg(): ?float
    {
        $avg = $this->reviews()->avg('reviews.rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function ratingCount(): int
    {
        return $this->reviews()->count();
    }
}
