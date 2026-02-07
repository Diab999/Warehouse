<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfController extends Controller
{
    public function generatePdf($id)
    {
        $invoice = SalesInvoice::with(['customer', 'salesInvoiceItems.product', 'paymentMethod', 'createdBy'])
            ->findOrFail($id);
        
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));
        
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
