<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category',
        'description',
        'price',
        'stock_quantity',
        'low_stock_threshold',
        'unit',
        'brand',
        'model_number',
        'power_watt',
        'capacity_kwh',
    ];

    protected $casts = [
        'price'             => 'decimal:2',
        'power_watt'        => 'decimal:2',
        'capacity_kwh'      => 'decimal:2',
        'stock_quantity'    => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_products')
            ->withPivot(['quantity', 'unit_price', 'notes'])
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeSearch($query, string $term)
    {
        return $query->where('name', 'like', "%{$term}%")
            ->orWhere('sku', 'like', "%{$term}%")
            ->orWhere('brand', 'like', "%{$term}%");
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold');
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function getStockValueAttribute(): float
    {
        return $this->stock_quantity * $this->price;
    }

    public function getStockPercentAttribute(): int
    {
        $max = match($this->category) {
            'panel'    => 100,
            'inverter' => 30,
            'battery'  => 20,
            'hardware', 'cable' => 300,
            default    => 50,
        };
        return min(100, (int) round(($this->stock_quantity / $max) * 100));
    }

    // ─── Business Logic ───────────────────────────────────────────────────────

    /**
     * Adjust stock and record the movement.
     */
    public function adjustStock(int $quantity, string $type, string $reason = '', ?int $projectId = null, ?int $userId = null): void
    {
        $before = $this->stock_quantity;
        $this->stock_quantity += $quantity;
        $this->save();

        StockMovement::create([
            'product_id'   => $this->id,
            'project_id'   => $projectId,
            'user_id'      => $userId,
            'type'         => $type,
            'quantity'     => $quantity,
            'stock_before' => $before,
            'stock_after'  => $this->stock_quantity,
            'reason'       => $reason,
        ]);
    }

}
