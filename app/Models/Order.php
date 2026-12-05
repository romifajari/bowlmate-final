<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // An active order keeps the table busy. The table becomes free when the order is done.
    public const ACTIVE_STATUSES = ['pending', 'confirmed', 'processing', 'ready'];

    // Batas jumlah kursi yang bisa dipilih pelanggan saat booking meja.
    public const MIN_SEATS = 1;

    public const MAX_SEATS = 6;

    protected $fillable = ['user_id', 'outlet_id', 'table_id', 'seats', 'status', 'subtotal', 'discount', 'total'];

    protected $casts = ['seats' => 'integer', 'subtotal' => 'integer', 'discount' => 'integer', 'total' => 'integer'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(OrderStatusLog::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
