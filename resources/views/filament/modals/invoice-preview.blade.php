<div class="invoice-preview bg-white p-6 rounded-lg shadow-sm">
    <!-- Invoice Header -->
    <div class="invoice-header border-b pb-4 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">INVOICE</h2>
                <p class="text-sm text-gray-600 mt-1">Invoice #{{ $invoice->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Date: {{ $invoice->invoice_date->format('M d, Y') }}</p>
                <p class="text-sm text-gray-600">Created By: {{ $invoice->createdBy->name ?? 'System Admin' }}</p>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="customer-info mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Bill To:</h3>
        <div class="bg-gray-50 p-4 rounded">
            <p class="font-medium text-gray-900">{{ $invoice->customer->name }}</p>
            <p class="text-sm text-gray-600">{{ $invoice->customer->phone }}</p>
            @if($invoice->customer->email)
                <p class="text-sm text-gray-600">{{ $invoice->customer->email }}</p>
            @endif
        </div>
    </div>

    <!-- Invoice Items -->
    <div class="invoice-items mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Items</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($invoice->salesInvoiceItems as $item)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $item->product->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($item->quantity, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">${{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Totals Section -->
    <div class="totals-section mb-6">
        <div class="flex justify-end">
            <div class="w-64">
                <div class="space-y-2">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-sm font-medium text-gray-600">Subtotal:</span>
                        <span class="text-sm font-medium text-gray-900">${{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-sm font-medium text-gray-600">Tax:</span>
                        <span class="text-sm font-medium text-gray-900">$0.00</span>
                    </div>
                    <div class="flex justify-between py-2 border-b-2 border-gray-300">
                        <span class="text-base font-semibold text-gray-900">Total:</span>
                        <span class="text-base font-semibold text-gray-900">${{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Information -->
    <div class="payment-info mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Payment Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-sm text-gray-600">Payment Method</p>
                <p class="font-medium text-gray-900">{{ $invoice->paymentMethod->name ?? 'Not specified' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-sm text-gray-600">Paid Amount</p>
                <p class="font-medium text-gray-900">${{ number_format($invoice->paid_amount, 2) }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-sm text-gray-600">Remaining Amount</p>
                <p class="font-medium text-gray-900">${{ number_format($invoice->remaining_amount, 2) }}</p>
            </div>
        </div>
        
        <!-- Payment Status Badge -->
        <div class="mt-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                @if($invoice->payment_status === 'paid') bg-green-100 text-green-800
                @elseif($invoice->payment_status === 'partially_paid') bg-yellow-100 text-yellow-800
                @else bg-red-100 text-red-800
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
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Notes</h3>
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-sm text-gray-700">{{ $invoice->notes }}</p>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="action-buttons mt-8 flex justify-end space-x-3">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Print Invoice
        </button>
        
        <a href="{{ route('sales.invoice.pdf', $invoice->id) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Download PDF
        </a>
    </div>
</div>

<style>
@media print {
    .action-buttons {
        display: none !important;
    }
    
    .invoice-preview {
        box-shadow: none !important;
        border: none !important;
    }
    
    body {
        margin: 0 !important;
        padding: 0 !important;
    }
}
</style>
