<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const CONDITION_GOOD = 'baik';

    public const CONDITION_DAMAGED = 'rusak';

    public const CONDITIONS = [
        self::CONDITION_GOOD => 'Baik',
        self::CONDITION_DAMAGED => 'Rusak',
    ];

    protected $fillable = [
        'sku',
        'name',
        'category',
        'unit',
        'stock',
        'minimum_stock',
        'selling_price',
        'condition',
        'supplier_id',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
            'selling_price' => 'decimal:2',
        ];
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->minimum_stock;
    }

    public function getFormattedStockAttribute(): string
    {
        return $this->formatQuantity($this->stock);
    }

    public function getFormattedMinimumStockAttribute(): string
    {
        return $this->formatQuantity($this->minimum_stock);
    }

    /** 20.00 -> "20", 1250.50 -> "1.250,5" */
    private function formatQuantity(mixed $value): string
    {
        $formatted = number_format((float) $value, 2, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }

    public function isDamaged(): bool
    {
        return $this->condition === self::CONDITION_DAMAGED;
    }
}
