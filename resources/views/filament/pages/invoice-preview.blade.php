<x-filament-panels::page>
    <div class="invoice-preview-container">
        <!-- Print Actions -->
        <div class="mb-6 flex justify-end space-x-3">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Invoice
            </button>
            
            <a href="{{ route('sales.invoice.pdf', $this->record->id) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download PDF
            </a>
        </div>

        <!-- Invoice Content -->
        <div class="invoice-preview bg-white p-6 rounded-lg shadow-sm border">
            @include('filament.modals.invoice-preview', ['invoice' => $this->record->load(['customer', 'salesInvoiceItems.product', 'paymentMethod', 'createdBy'])])
        </div>
    </div>

    <style>
        @media print {
            .invoice-preview-container button,
            .invoice-preview-container a {
                display: none !important;
            }
            
            .invoice-preview-container {
                margin: 0 !important;
                padding: 0 !important;
            }
            
            .invoice-preview {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 20px !important;
            }
            
            body {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</x-filament-panels::page>
