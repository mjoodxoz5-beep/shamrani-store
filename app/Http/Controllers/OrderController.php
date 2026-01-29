<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        // جلب الطلبات الخاصة بالمستخدم
        $orders = Order::where('user_id', auth()->id())->get();

        return view('my-orders', compact('orders'));
    }

    public function show($id)
    {
        // جلب الطلب مع العناصر المرتبطة به + المنتج + الخيار
        $order = Order::where('user_id', auth()->id())
                      ->where('id', $id)
                      ->with(['items.product', 'items.option'])
                      ->firstOrFail();

        return view('order-details', compact('order'));
    }
}
