<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .invoice-header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
            margin: 0;
        }
        
        .invoice-number {
            font-size: 14px;
            color: #6b7280;
            margin-top: 5px;
        }
        
        .invoice-date {
            font-size: 14px;
            color: #6b7280;
        }
        
        .customer-info {
            margin-bottom: 30px;
        }
        
        .customer-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 10px;
        }
        
        .customer-details {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
        }
        
        .customer-name {
            font-weight: 600;
            color: #111827;
            margin-bottom: 5px;
        }
        
        .customer-contact {
            font-size: 14px;
            color: #6b7280;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .items-table th,
        .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .items-table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }
        
        .items-table td {
            font-size: 14px;
            color: #111827;
        }
        
        .totals-section {
            margin-bottom: 30px;
        }
        
        .totals-table {
            width: 300px;
            margin-left: auto;
        }
        
        .totals-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .totals-table .total-row {
            border-top: 2px solid #374151;
            font-weight: 600;
            font-size: 16px;
        }
        
        .payment-info {
            margin-bottom: 30px;
        }
        
        .payment-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 15px;
        }
        
        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .payment-item {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
        }
        
        .payment-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        
        .payment-value {
            font-weight: 600;
            color: #111827;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-paid {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .status-partial {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-unpaid {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .notes-section {
            margin-top: 30px;
        }
        
        .notes-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 10px;
        }
        
        .notes-content {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            color: #374151;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Invoice Header -->
    <div class="invoice-header">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h1 class="invoice-title">INVOICE</h1>
                <p class="invoice-number">Invoice #{{ $invoice->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="invoice-date">Date: {{ $invoice->invoice_date->format('M d, Y') }}</p>
                <p class="invoice-date">Created By: {{ $invoice->createdBy->name ?? 'System Admin' }}</p>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="customer-info">
        <h3 class="customer-title">Bill To:</h3>
        <div class="customer-details">
            <div class="customer-name">{{ $invoice->customer->name }}</div>
            <div class="customer-contact">{{ $invoice->customer->phone }}</div>
            @if($invoice->customer->email)
                <div class="customer-contact">{{ $invoice->customer->email }}</div>
            @endif
        </div>
    </div>

    <!-- Invoice Items -->
    <div class="items-section">
        <h3 class="customer-title">Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->salesInvoiceItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ number_format($item->quantity, 2) }}</td>
                        <td>${{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals Section -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">${{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Tax:</td>
                <td class="text-right">$0.00</td>
            </tr>
            <tr class="total-row">
                <td>Total:</td>
                <td class="text-right">${{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Payment Information -->
    <div class="payment-info">
        <h3 class="payment-title">Payment Information</h3>
        <div class="payment-grid">
            <div class="payment-item">
                <div class="payment-label">Payment Method</div>
                <div class="payment-value">{{ $invoice->paymentMethod->name ?? 'Not specified' }}</div>
            </div>
            <div class="payment-item">
                <div class="payment-label">Paid Amount</div>
                <div class="payment-value">${{ number_format($invoice->paid_amount, 2) }}</div>
            </div>
            <div class="payment-item">
                <div class="payment-label">Remaining Amount</div>
                <div class="payment-value">${{ number_format($invoice->remaining_amount, 2) }}</div>
            </div>
        </div>
        
        <!-- Payment Status -->
        <div>
            <span class="status-badge 
                @if($invoice->payment_status === 'paid') status-paid
                @elseif($invoice->payment_status === 'partially_paid') status-partial
                @else status-unpaid
                @endif">
                @if($invoice->payment_status === 'paid') Paid
                @elseif($invoice->payment_status === 'partially_paid') Partially Paid
                @else Unpaid
                @endif
            </span>
        </div>
    </div>

    <!-- Notes -->
    @if($invoice->notes)
        <div class="notes-section">
            <h3 class="notes-title">Notes</h3>
            <div class="notes-content">{{ $invoice->notes }}</div>
        </div>
    @endif
</body>
</html>
