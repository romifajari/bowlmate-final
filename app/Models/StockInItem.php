<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockInItem extends Model
{
    protected $fillable = ['stock_in_id', 'menu_id', 'quantity'];

    protected $casts = ['quantity' => 'integer'];

    public function stockIn()
    {
        return $this->belongsTo(StockIn::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
