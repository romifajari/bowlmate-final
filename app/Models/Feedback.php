<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    public const TYPE_POSITIVE = 'positive';

    public const TYPE_NEGATIVE = 'negative';

    protected $fillable = [
        'order_id',
        'user_id',
        'type',
        'content',
        'status',
        'response',
        'handled_by',
        'handled_at',
    ];

    protected $casts = ['handled_at' => 'datetime'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function isPositive(): bool
    {
        return $this->type === self::TYPE_POSITIVE;
    }

    public function typeLabel(): string
    {
        return $this->isPositive() ? 'Masukan Positif' : 'Masukan Negatif';
    }

    public function typeBadgeClass(): string
    {
        return $this->isPositive() ? 'text-bg-success' : 'text-bg-danger';
    }
}
