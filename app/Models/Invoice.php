<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
//use Illuminate\Support\Facades\DB;

class Invoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'invoice_number',
        'project_id',
        'customer_id',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'status',
        'issue_date',
        'due_date',
        'paid_date',
        'payment_method',
        'notes',
        'terms',
    ];

    protected $casts = [
        'subtotal'        => 'decimal:2',
        'tax_rate'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount'    => 'decimal:2',
        'issue_date'      => 'date',
        'due_date'        => 'date',
        'paid_date'       => 'date',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->where('status', 'sent')
                    ->where('due_date', '<', now()->toDateString());
            });
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where('invoice_number', 'like', "%{$term}%")
            ->orWhereHas('customer', fn ($q) => $q->where('name', 'like', "%{$term}%"))
            ->orWhereHas('project', fn ($q) => $q->where('title', 'like', "%{$term}%"));
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'sent' && $this->due_date < now()->toDateString();
    }

    public function getDaysOverdueAttribute(): int
    {
        if (!$this->is_overdue) {
            return 0;
        }
        return (int) now()->diffInDays($this->due_date);
    }

    // ─── Business Logic ───────────────────────────────────────────────────────

    /**
     * Recalculate totals from line items.
     */
    public function recalculateTotals(): void
    {
        $subtotal = $this->items()->sum(\DB::raw('quantity * unit_price'));
        $tax      = round($subtotal * ($this->tax_rate / 100), 2);
        $total    = $subtotal + $tax - $this->discount_amount;

        $this->update([
            'subtotal'    => $subtotal,
            'tax_amount'  => $tax,
            'total_amount' => max(0, $total),
        ]);
    }

    /**
     * Mark the invoice as paid.
     */
    public function markAsPaid(string $paymentMethod = 'bank_transfer'): void
    {
        $this->update([
            'status'         => 'paid',
            'paid_date'      => now()->toDateString(),
            'payment_method' => $paymentMethod,
        ]);
    }

    /**
     * Generate the next invoice number.
     */
    public static function generateNumber(): string
    {
        $year  = date('Y');
        $month = date('m');
        $last  = static::whereYear('created_at', $year)->max('id') ?? 0;
        return sprintf('INV-%s%s-%04d', $year, $month, $last + 1);
    }

}
