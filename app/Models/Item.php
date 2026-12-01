<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = ['name', 'sku', 'category_id', 'unit_id', 'initial_stock', 'current_stock', 'min_stock'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLow(): bool
    {
        return $this->current_stock <= $this->min_stock;
    }

    /** aman | menipis | habis */
    public function status(): string
    {
        return $this->current_stock <= 0 ? 'habis' : ($this->current_stock <= $this->min_stock ? 'menipis' : 'aman');
    }

    public static function counts(): array
    {
        return [
            'all' => static::count(),
            'aman' => static::whereColumn('current_stock', '>', 'min_stock')->count(),
            'menipis' => static::where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'min_stock')->count(),
            'habis' => static::where('current_stock', 0)->count(),
        ];
    }
}
