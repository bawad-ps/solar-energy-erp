<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'customer_id',
        'title',
        'description',
        'status',
        'estimated_kw',
        'actual_kw',
        'panel_count',
        'roof_type',
        'installation_address',
        'site_visit_date',
        'permit_submitted_date',
        'permit_approved_date',
        'start_date',
        'completion_date',
        'notes',
        'assigned_to',
    ];

    protected $casts = [
        'estimated_kw'         => 'decimal:2',
        'actual_kw'            => 'decimal:2',
        'site_visit_date'      => 'date',
        'permit_submitted_date' => 'date',
        'permit_approved_date'  => 'date',
        'start_date'           => 'date',
        'completion_date'      => 'date',
    ];

    // Status workflow order
    public const STATUS_ORDER = [
        'lead'         => 1,
        'site_visit'   => 2,
        'permitting'   => 3,
        'installation' => 4,
        'completed'    => 5,
        'cancelled'    => 0,
    ];

    public const STATUS_LABELS = [
        'lead'         => 'Lead',
        'site_visit'   => 'Site Visit',
        'permitting'   => 'Permitting',
        'installation' => 'Installation',
        'completed'    => 'Completed',
        'cancelled'    => 'Cancelled',
    ];

    public const STATUS_COLORS = [
        'lead'         => 'yellow',
        'site_visit'   => 'blue',
        'permitting'   => 'purple',
        'installation' => 'orange',
        'completed'    => 'green',
        'cancelled'    => 'red',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'project_products')
            ->withPivot(['quantity', 'unit_price', 'notes'])
            ->withTimestamps();
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeSearch($query, string $term)
    {
        return $query->where('title', 'like', "%{$term}%")
            ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', "%{$term}%"));
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    public function getProgressPercentAttribute(): int
    {
        return (int) round((self::STATUS_ORDER[$this->status] / 5) * 100);
    }

    public function getTotalInvoicedAttribute(): float
    {
        return $this->invoices()->whereIn('status', ['sent', 'paid'])->sum('total_amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->invoices()->where('status', 'paid')->sum('total_amount');
    }

    // ─── Business Logic ───────────────────────────────────────────────────────

    /**
     * Advance the project to the next status in the workflow.
     */
    public function advanceStatus(): bool
    {
        $order   = self::STATUS_ORDER[$this->status] ?? 0;
        $next    = array_search($order + 1, self::STATUS_ORDER);

        if ($next === false || $next === 'cancelled') {
            return false;
        }

        $this->status = $next;

        if ($next === 'completed') {
            $this->completion_date = now()->toDateString();
        }

        return $this->save();
    }
}
