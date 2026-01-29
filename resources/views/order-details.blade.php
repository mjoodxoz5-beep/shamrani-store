<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الطلب رقم {{ $order->id }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family:'Segoe UI';
            background:#f7f7f7;
            margin:0;
        }

        .top-bar {
            width:100%;
            height:6px;
            background:#FFD700;
        }

        .container {
            max-width:850px;
            margin:35px auto;
            background:white;
            padding:30px;
            border-radius:14px;
            border-right:7px solid #FFD700;
            border-left:7px solid #FFD700;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            text-align:center;
            margin-bottom:10px;
            font-size:28px;
            color:#222;
            font-weight:bold;
        }

        .title-line {
            width:80px;
            height:4px;
            background:#FFD700;
            margin:10px auto 30px;
            border-radius:4px;
        }

        .order-info {
            background:#fff;
            padding:20px;
            border-radius:12px;
            border:1px solid #eee;
            margin-bottom:25px;
            font-size:17px;
            line-height:1.8;
            color:#333;
        }

        .item {
            display:flex;
            gap:18px;
            padding:15px 0;
            border-bottom:1px solid #eee;
        }

        .item:last-child {
            border-bottom:none;
        }

        .item img {
            width:95px;
            height:95px;
            border-radius:10px;
            object-fit:cover;
            border:2px solid #FFD700;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
        }

        .title {
            font-size:18px;
            font-weight:bold;
            color:#222;
        }

        .info {
            margin-top:6px;
            color:#555;
            line-height:1.7;
            font-size:15px;
        }

        .back-btn {
            display:block;
            background:#FFD700;
            color:#000;
            padding:14px;
            text-align:center;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
            margin-top:30px;
            font-size:18px;
            border:2px solid #000;
            transition:0.2s;
        }

        .back-btn:hover {
            background:#e6c200;
        }

        .invoice-btn {
            background:#000;
            color:#FFD700;
            padding:10px 16px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
            border:2px solid #FFD700;
            display:inline-block;
            margin-bottom:20px;
        }

        .invoice-btn:hover {
            background:#222;
        }

        .buy-again {
            margin-top:8px;
            display:inline-block;
            background:#FFD700;
            color:#000;
            padding:6px 10px;
            border-radius:6px;
            font-size:14px;
            font-weight:bold;
            text-decoration:none;
            border:1px solid #000;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="container">

    <h1>تفاصيل الطلب</h1>
    <div class="title-line"></div>

    <!-- معلومات الطلب -->
    <div class="order-info">
        <strong>رقم الطلب:</strong> {{ $order->id }} <br>
        <strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }} <br>
        <strong>المجموع:</strong> {{ $order->total }} ريال <br>
        <strong>رقم العملية:</strong> {{ $order->transaction_id ?? '—' }}
    </div>

    <!-- زر الفاتورة -->
    <a href="/invoice/{{ $order->id }}" class="invoice-btn">عرض الفاتورة</a>

    <!-- المنتجات داخل الطلب -->
    @foreach($order->items as $item)
        <div class="item">

            <!-- الصورة -->
            <img src="{{ $item->product ? asset('storage/' . $item->product->image) : asset('no-image.png') }}">

            <div>
                <!-- اسم المنتج -->
                <div class="title">
                    {{ $item->product->name ?? $item->product_name }}
                </div>

                <div class="info">
                    @if($item->option_name)
                        الخيار: {{ $item->option_name }} <br>
                    @endif

                    السعر: {{ $item->price }} ريال <br>
                    الكمية: {{ $item->qty }} <br>
                    الإجمالي: {{ $item->price * $item->qty }} ريال
                </div>

                <!-- زر إعادة الشراء -->
                @if($item->product)
                    <a class="buy-again" href="/product/{{ $item->product_id }}">إعادة الشراء</a>
                @endif

            </div>

        </div>
    @endforeach

    <a href="/orders" class="back-btn">الرجوع للمشتريات</a>

</div>

</body>
</html>
