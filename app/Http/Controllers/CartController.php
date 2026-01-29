<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProductOption;
use App\Helpers\Zatca;

class CartController extends Controller
{
    // إضافة منتج للسلة
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);

        $product = Product::findOrFail($request->product_id);

        // جلب الخيار إذا تم اختياره
        $option = null;
        if ($request->option_id && $request->option_id != 0) {
            $option = ProductOption::find($request->option_id);
        }

        // السعر النهائي حسب الخيار + تقريب
        $finalPrice = $option ? $option->price : $product->price;
        $finalPrice = round($finalPrice, 2);

        // دمج المنتج إذا كان موجود بنفس الخيار
        $found = false;
        foreach ($cart as &$item) {
            if (
                $item['product_id'] == $product->id &&
                $item['option_id'] == ($option->id ?? null)
            ) {
                $item['qty'] += (int) $request->qty;
                $found = true;
                break;
            }
        }

        // إضافة منتج جديد للسلة
        if (!$found) {
            $cart[] = [
                'product_id'   => $product->id,
                'name'         => $product->name,
                'image'        => $product->image,
                'option_id'    => $option->id ?? null,
                'option_name'  => $option->name ?? null,
                'price'        => $finalPrice,
                'qty'          => (int) $request->qty,
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['status' => 'success']);
    }

    // عرض السلة
    public function view()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    // حذف منتج من السلة
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        $cart = array_filter($cart, function ($item) use ($request) {
            return !(
                $item['product_id'] == $request->product_id &&
                $item['option_id'] == $request->option_id
            );
        });

        session()->put('cart', array_values($cart));

        return redirect('/cart')->with('success', 'تم حذف المنتج من السلة');
    }

    // صفحة الدفع Checkout
    public function checkoutPage()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'السلة فارغة');
        }

        return view('checkout', compact('cart'));
    }

    // العودة من Tap (أونلاين)
    public function tapCallback(Request $request)
    {
        $tap_id = $request->tap_id;

        $secret = "YOUR_SECRET_KEY";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.tap.company/v2/charges/$tap_id");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $secret"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($result["status"] == "CAPTURED") {
            return $this->checkoutSuccess($tap_id);
        }

        return "فشل الدفع";
    }

    // إنشاء الطلب + الفاتورة + QR ZATCA بعد نجاح Tap
    public function checkoutSuccess($transaction_id = null)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart');
        }

        // حساب الإجمالي بشكل صحيح بدون كسور
        $subtotal = round(array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart)), 2);
        $tax      = round($subtotal * 0.15, 2);
        $total    = round($subtotal + $tax, 2);

        $order = Order::create([
            'user_id'        => 1,
            'total'          => $total,
            'transaction_id' => $transaction_id,
        ]);

        foreach ($cart as $item) {
            $order->items()->create([
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'option_id'    => $item['option_id'] ?? null,
                'option_name'  => $item['option_name'] ?? null,
                'price'        => round($item['price'], 2),
                'qty'          => $item['qty'],
                'total'        => round($item['price'] * $item['qty'], 2),
            ]);
        }

        $qr = Zatca::generateQRCode(
            sellerName: "مؤسسة الشمراني للمواد",
            vatNumber: "123456789000003",
            invoiceDate: now()->toIso8601String(),
            totalWithVat: $total,
            vatAmount: $tax
        );

        $order->qr_code = $qr;
        $order->save();

        session()->forget('cart');

        return redirect('/invoice/' . $order->id);
    }
}
