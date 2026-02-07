<div class="space-y-6">
    <!-- Invoice Basic Information -->
    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Invoice Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Invoice Number</label>
                <p class="mt-1 text-sm text-gray-900 font-semibold">{{ $invoice->invoice_number }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Invoice Date</label>
                <p class="mt-1 text-sm text-gray-900">{{ $invoice->invoice_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Warehouse</label>
                <p class="mt-1 text-sm text-gray-900">{{ $invoice->warehouse->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                <p class="mt-1 text-sm text-gray-900">{{ $invoice->paymentMethod?->name ?? 'Not specified' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Payment Status</label>
                <span class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
            <div>
                <label class="block text-sm font-medium text-gray-700">Created By</label>
                <p class="mt-1 text-sm text-gray-900">{{ $invoice->creator->name }}</p>
            </div>
        </div>
        
        <!-- Financial Summary -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center">
                    <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                    <p class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($invoice->total_amount, 2) }}</p>
                </div>
                <div class="text-center">
                    <label class="block text-sm font-medium text-gray-700">Paid Amount</label>
                    <p class="mt-1 text-lg font-semibold text-green-600">${{ number_format($invoice->paid_amount, 2) }}</p>
                </div>
                <div class="text-center">
                    <label class="block text-sm font-medium text-gray-700">Remaining Amount</label>
                    <p class="mt-1 text-lg font-semibold text-red-600">${{ number_format($invoice->remaining_amount, 2) }}</p>
                </div>
            </div>
        </div>
        
        @if($invoice->notes)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <label class="block text-sm font-medium text-gray-700">Notes</label>
            <p class="mt-1 text-sm text-gray-900">{{ $invoice->notes }}</p>
        </div>
        @endif
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Invoice Items</h3>
        </div>
        
        @if($invoice->salesInvoiceItems->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Warehouse</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($invoice->salesInvoiceItems as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $item->product->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($item->quantity, 2) }} {{ $item->product->unit->name ?? '' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($item->unit_price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            ${{ number_format($item->subtotal, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $invoice->warehouse->name }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Totals Section -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <span class="font-medium">Total Items:</span> {{ $invoice->salesInvoiceItems->count() }} products
                </div>
                <div class="text-sm text-gray-600">
                    <span class="font-medium">Total Quantity:</span> {{ number_format($invoice->salesInvoiceItems->sum('quantity'), 2) }} units
                </div>
                <div class="text-lg font-semibold text-gray-900">
                    <span class="font-medium">Total Amount:</span> ${{ number_format($invoice->total_amount, 2) }}
                </div>
            </div>
        </div>
        @else
        <div class="px-6 py-8 text-center">
            <p class="text-gray-500">No items found for this invoice.</p>
        </div>
        @endif
    </div>
</div>
