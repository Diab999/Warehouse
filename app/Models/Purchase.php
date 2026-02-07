<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'warehouse_id',
        'warehouse_ids',
        'invoice_number',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'purchase_date',
        'notes',
        'distribute_to_multiple_warehouses',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'purchase_date' => 'date',
        'distribute_to_multiple_warehouses' => 'boolean',
        'warehouse_ids' => 'array',
    ];

    /**
     * Get the supplier that owns the purchase.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the warehouse that owns the purchase.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the purchase items for this purchase.
     */
    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * Get the status options.
     */
    public static function getStatusOptions(): array
    {
        return [
            'paid' => 'Paid',
            'partially_paid' => 'Partially Paid',
            'unpaid' => 'Unpaid',
        ];
    }

    /**
     * Calculate and update totals.
     */
    public function calculateTotals(): void
    {
        $totalAmount = $this->purchaseItems()->sum('subtotal');
        $remainingAmount = $totalAmount - $this->paid_amount;
        
        $this->update([
            'total_amount' => $totalAmount,
            'remaining_amount' => $remainingAmount,
        ]);
    }

    /**
     * Update status based on payment.
     */
    public function updateStatus(): void
    {
        if ($this->paid_amount == 0) {
            $status = 'unpaid';
        } elseif ($this->paid_amount >= $this->total_amount) {
            $status = 'paid';
        } else {
            $status = 'partially_paid';
        }

        $this->update(['status' => $status]);
    }
}
