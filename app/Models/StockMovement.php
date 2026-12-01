<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = ['item_id', 'user_id', 'type', 'quantity', 'moved_at', 'note'];

    protected function casts(): array
    {
        return ['moved_at' => 'date'];
    }

    public function number(): string
    {
        return ($this->type === 'in' ? 'BM-' : 'BK-').str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
