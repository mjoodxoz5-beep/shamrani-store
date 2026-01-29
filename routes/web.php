<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| صفحات الموقع الأساسية
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $products = Product::all();
    return view('welcome', compact('products'));
});

Route::get('/shop', function () {
    $products = Product::all();
    return view('shop', compact('products'));
});

Route::get('/product/{id}', function ($id) {
    $product = Product::findOrFail($id);
    return view('product', compact('product'));
});

/*
|--------------------------------------------------------------------------
| 🔍 البحث عن المنتجات
|--------------------------------------------------------------------------
*/

Route::get('/search', function (Request $request) {
    $query = $request->input('q');

    $products = Product::where('name_en', 'like', "%$query%")
        ->orWhere('name_ar', 'like', "%$query%")
        ->orWhere('part_number', 'like', "%$query%")
        ->get();

    return view('search-results', compact('products', 'query'));
})->name('search');

/*
|--------------------------------------------------------------------------
| نظام تسجيل دخول العميل
|--------------------------------------------------------------------------
*/

Route::get('/customer-login', function () {
    return view('auth.select-login');
});

Route::get('/login-existing', function () {
    return view('auth.login-existing');
});
Route::post('/login-existing', [AuthController::class, 'loginExisting']);

Route::get('/login-new', function () {
    return view('auth.login-new');
});
Route::post('/login-new', [AuthController::class, 'newRegisterStep1']);

Route::get('/enter-name', function () {
    return view('auth.enter-name');
});
Route::post('/enter-name', [AuthController::class, 'saveName']);

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Route::get('/account', function () {
    if (!session()->has('customer_id')) {
        return redirect('/customer-login');
    }

    $user = \App\Models\User::find(session('customer_id'));
    return view('account', compact('user'));
});

Route::post('/account/update', function (Request $request) {
    if (!session()->has('customer_id')) {
        return redirect('/customer-login');
    }

    $user = \App\Models\User::find(session('customer_id'));

    $request->validate([
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|min:8',
        'password' => 'nullable|min:4',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;

    if ($request->password) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    session(['customer_name' => $user->name]);

    return back()->with('success', '✔ تم تحديث معلومات حسابك بنجاح');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| السلة والدفع
|--------------------------------------------------------------------------
*/

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'view'])->name('cart.view');

Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/clear-cart', function () {
    session()->forget('cart');
    return 'تم مسح السلة';
});

/*
|--------------------------------------------------------------------------
| صفحة الدفع Checkout
|--------------------------------------------------------------------------
*/

Route::get('/checkout', function () {
    if (!session()->has('customer_id')) {
        return redirect('/customer-login')->with('error', 'يجب تسجيل الدخول قبل إتمام الطلب');
    }
    return app(CartController::class)->checkoutPage();
})->name('checkout');

/*
|--------------------------------------------------------------------------
| إرسال الطلب من صفحة الدفع
|--------------------------------------------------------------------------
*/

Route::post('/checkout/submit', [CheckoutController::class, 'submit'])->name('checkout.submit');

/*
|--------------------------------------------------------------------------
| صفحة مشترياتي
|--------------------------------------------------------------------------
*/

Route::get('/orders', function () {
    if (!session()->has('customer_id')) {
        return redirect('/customer-login');
    }

    $customerId = session('customer_id');

    $orders = Order::where('user_id', $customerId)
        ->with('items.product')
        ->orderBy('id', 'desc')
        ->get();

    return view('orders', compact('orders'));
});

Route::get('/order/{id}', function ($id) {
    if (!session()->has('customer_id')) {
        return redirect('/customer-login');
    }

    $customerId = session('customer_id');

    $order = Order::where('user_id', $customerId)
        ->with('items.product')
        ->findOrFail($id);

    return view('order-details', compact('order'));
});

/*
|--------------------------------------------------------------------------
| الفاتورة الإلكترونية
|--------------------------------------------------------------------------
*/

Route::get('/invoice/{id}', function ($id) {
    $order = Order::with('items.product')->findOrFail($id);
    return view('invoice', compact('order'));
});

// تحميل الفاتورة PDF
Route::get('/invoice/{id}/pdf', [InvoiceController::class, 'downloadPDF'])->name('invoice.pdf');

/*
|--------------------------------------------------------------------------
| إنشاء طلب تجريبي
|--------------------------------------------------------------------------
*/

Route::get('/test-order', function () {

    $order = Order::create([
        'user_id' => 1,
        'customer_name' => 'عميل تجريبي',
        'customer_phone' => '0500000000',
        'city' => 'الرياض',
        'address' => 'عنوان تجريبي',
        'notes' => null,
        'payment_method' => 'test',
        'subtotal' => 100,
        'vat' => 15,
        'total' => 115,
        'transaction_id' => 'TEST-' . rand(1000,9999),
    ]);

    $order->items()->create([
        'product_id' => 1,
        'option_id' => null,
        'option_name' => null,
        'price' => 100,
        'qty' => 1,
        'total' => 100,
    ]);

    $qr = \App\Helpers\Zatca::generateQRCode(
        sellerName: "مؤسسة الشمراني للمواد",
        vatNumber: "123456789000003",
        invoiceDate: now()->toIso8601String(),
        totalWithVat: 115,
        vatAmount: 15
    );

    $order->qr_code = $qr;
    $order->save();

    return redirect('/invoice/' . $order->id);
})->name('test.order');

/*
|--------------------------------------------------------------------------
| نظام المدير
|--------------------------------------------------------------------------
*/

// حل مشكلة Route [login] not defined
Route::get('/login', function () {
    return redirect('/admin-login');
})->name('login');

Route::get('/admin-login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin-login', [AuthenticatedSessionController::class, 'store']);

Route::get('/admin-dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

// عرض جميع الطلبات
Route::get('/admin/orders', function () {
    $orders = Order::with('items.product')->orderBy('id', 'desc')->get();
    return view('admin.admin-orders', compact('orders'));
})->middleware('auth')->name('admin.orders');

// عرض تفاصيل الطلب
Route::get('/admin/orders/{id}', function ($id) {
    $order = Order::with('items.product')->findOrFail($id);
    return view('admin.admin-order-details', compact('order'));
})->middleware('auth')->name('admin.orders.show');

/*
|--------------------------------------------------------------------------
| CRUD للمنتجات
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

    Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/admin/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');

    // ⭐ استيراد ملف Excel
    Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
});

/*
|--------------------------------------------------------------------------
| ⭐⭐ نقل صور Imgur إلى imgbb — النسخة الجديدة فقط
|--------------------------------------------------------------------------
*/

Route::get('/admin/migrate-images', function () {

    $apiKey = env('IMGBB_API_KEY');

    if (!$apiKey) {
        return "❌ مفتاح IMGBB_API_KEY غير موجود في ملف .env";
    }

    // نعالج 5 صور فقط في كل تشغيل
    $products = \App\Models\Product::where('image', 'like', '%imgur.com%')
        ->limit(5)
        ->get();

    if ($products->count() == 0) {
        return "🎉 تم الانتهاء من نقل جميع الصور!";
    }

    $log = [];

    foreach ($products as $product) {

        $oldUrl = trim($product->image);

        try {
            // تحميل الصورة بمهلة 5 ثواني فقط
            $responseImg = \Illuminate\Support\Facades\Http::timeout(5)->get($oldUrl);

            if (!$responseImg->successful()) {
                $log[] = "⚠️ [ID {$product->id}] فشل تحميل الصورة من Imgur — تم تجاوزها";
                continue;
            }

            $imageData = base64_encode($responseImg->body());

            $response = \Illuminate\Support\Facades\Http::asForm()->post("https://api.imgbb.com/1/upload", [
                'key' => $apiKey,
                'image' => $imageData,
            ]);

            if ($response->successful()) {
                $newUrl = $response->json()['data']['url'];
                $product->image = $newUrl;
                $product->save();
                $log[] = "✅ [ID {$product->id}] تم التحديث: $newUrl";
            } else {
                $log[] = "❌ [ID {$product->id}] فشل رفع الصورة: " . $response->body();
            }

        } catch (\Exception $e) {
            $log[] = "❌ [ID {$product->id}] خطأ: " . $e->getMessage();
        }
    }

    $log[] = "<br>🔄 أعد تحميل الصفحة لمتابعة الدفعة التالية…";

    return implode("<br>", $log);
})->middleware('auth')->name('admin.migrate.images');

Route::get('/admin/customers', [AdminController::class, 'showCustomers']);
use App\Http\Controllers\AdminController;

Route::get('/admin/customers', [AdminController::class, 'showCustomers']);
