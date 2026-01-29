<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function downloadPDF($id)
    {
        // إزالة علاقة user لأنها غير موجودة في موديل Order
        $order = Order::with('items.product')->findOrFail($id);

        $pdf = Pdf::loadView('invoice', compact('order'))->setPaper('a4');

        return $pdf->download("invoice-{$order->id}.pdf");
    }
}
