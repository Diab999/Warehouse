<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'warehouse_id',
        'invoice_number',
        'invoice_date',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'payment_method_id',
        'created_by',
        'created_by_user_id',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the customer that owns the sales invoice.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the warehouse that owns the sales invoice.
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the payment method for this sales invoice.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the user who created this sales invoice.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who created this sales invoice (new field).
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * Get the sales invoice items for this invoice.
     */
    public function salesInvoiceItems(): HasMany
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    /**
     * Get the payment status options.
     */
    public static function getPaymentStatusOptions(): array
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
        $totalAmount = $this->salesInvoiceItems()->sum('subtotal');
        $remainingAmount = $totalAmount - $this->paid_amount;
        
        $this->update([
            'total_amount' => $totalAmount,
            'remaining_amount' => $remainingAmount,
        ]);
    }

    /**
     * Update payment status based on payment.
     */
    public function updatePaymentStatus(): void
    {
        if ($this->paid_amount == 0) {
            $status = 'unpaid';
        } elseif ($this->paid_amount >= $this->total_amount) {
            $status = 'paid';
        } else {
            $status = 'partially_paid';
        }

        $this->update(['payment_status' => $status]);
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($invoice) {
            // Ensure total_amount is set (default to 0 if not set)
            if (!isset($invoice->total_amount) || $invoice->total_amount === null) {
                $invoice->total_amount = 0.00;
            }
            
            // Calculate remaining_amount if not set
            if (!isset($invoice->remaining_amount) || $invoice->remaining_amount === null) {
                $invoice->remaining_amount = $invoice->total_amount - ($invoice->paid_amount ?? 0);
            }
        });
    }
}
