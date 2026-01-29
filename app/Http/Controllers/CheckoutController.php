<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function submit(Request $request)
    {
        // التحقق من البيانات
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'city' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
        ]);

        // جلب السلة من السيشن
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'السلة فارغة');
        }

        // حساب الإجمالي بشكل صحيح بدون كسور
        $subtotal = round(array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart)), 2);
        $vat      = round($subtotal * 0.15, 2);
        $final    = round($subtotal + $vat, 2);

        // إنشاء الطلب
        $order = Order::create([
            'user_id'        => session('customer_id'),
            'customer_name'  => $request->name,
            'customer_phone' => $request->phone,
            'city'           => $request->city,
            'address'        => $request->address,
            'notes'          => $request->notes,
            'payment_method' => $request->payment_method,
            'subtotal'       => $subtotal,
            'vat'            => $vat,
            'total'          => $final,
        ]);

        // إضافة المنتجات للطلب
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'option_id'    => $item['option_id'] ?? null,
                'product_name' => $item['name'],
                'price'        => round($item['price'], 2),
                'qty'          => $item['qty'],
                'total'        => round($item['price'] * $item['qty'], 2),
            ]);
        }

        // توليد QR Code النظامي
        $qr = \App\Helpers\Zatca::generateQRCode(
            sellerName: "مؤسسة محمد عايض الشمراني التجارية",
            vatNumber: "300044019100003",
            invoiceDate: now()->toIso8601String(),
            totalWithVat: $final,
            vatAmount: $vat
        );

        // حفظ الباركود
        $order->qr_code = is_array($qr)
            ? ($qr['base64'] ?? '')
            : (is_object($qr) ? ($qr->base64 ?? '') : $qr);

        $order->save();

        // تفريغ السلة
        session()->forget('cart');

        // تحويل العميل لصفحة الفاتورة
        return redirect('/invoice/' . $order->id);
    }
}
