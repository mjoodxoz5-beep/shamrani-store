<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مشترياتي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI';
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

        .order-box {
            background:#fff;
            border:1px solid #e6e6e6;
            padding:20px;
            border-radius:12px;
            margin-bottom:25px;
            box-shadow:0 2px 6px rgba(0,0,0,0.05);
        }

        .order-header {
            font-size:18px;
            font-weight:bold;
            margin-bottom:15px;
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

        .qty-box {
            margin-top:10px;
        }

        .qty-box input {
            width:75px;
            padding:6px;
            border-radius:6px;
            border:1px solid #ccc;
            text-align:center;
            font-size:15px;
        }

        .btn {
            background:#FFD700;
            color:#000;
            padding:9px 14px;
            border-radius:6px;
            text-decoration:none;
            font-weight:bold;
            display:inline-flex;
            align-items:center;
            gap:6px;
            margin-top:12px;
            border:2px solid #000;
            transition:0.2s;
        }

        .btn:hover {
            background:#e6c200;
        }

        .btn svg {
            width:18px;
            height:18px;
        }

        .invoice-btn {
            background:#000;
            color:#FFD700;
            padding:8px 14px;
            border-radius:6px;
            text-decoration:none;
            font-weight:bold;
            border:2px solid #FFD700;
            float:left;
            margin-top:-10px;
        }

        .invoice-btn:hover {
            background:#222;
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

        .empty {
            text-align:center;
            padding:50px;
            font-size:20px;
            color:#777;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="container">

    <h1>مشترياتي</h1>
    <div class="title-line"></div>

    @if($orders->count() == 0)
        <div class="empty">لا توجد مشتريات سابقة حتى الآن.</div>
    @else
        @foreach($orders as $order)
            <div class="order-box">

                <div class="order-header">
                    رقم الطلب: {{ $order->id }}
                    — التاريخ: {{ $order->created_at->format('Y-m-d') }}
                    — المجموع: {{ $order->total }} ريال
                </div>

                <a href="/invoice/{{ $order->id }}" class="invoice-btn">عرض الفاتورة</a>

                <div style="clear:both; margin-bottom:10px;"></div>

                @foreach($order->items as $item)
                    <div class="item">

                        <img src="{{ $item->product && $item->product->image ? asset('storage/' . $item->product->image) : asset('images/no-image.png') }}">

                        <div>
                            <div class="title">
                                {{ $item->product ? $item->product->name : 'منتج محذوف' }}
                            </div>

                            <div class="info">
                                @if($item->option_name)
                                    الخيار: {{ $item->option_name }} <br>
                                @endif

                                السعر وقت الشراء: {{ $item->price }} ريال <br>
                                الكمية السابقة: {{ $item->qty }}
                            </div>

                            <div class="qty-box">
                                <label>الكمية الجديدة:</label>
                                <input type="number" id="qty_{{ $item->id }}" value="1" min="1">
                            </div>

                            @if($item->product)
                                <a href="#"
                                   class="btn"
                                   onclick="buyAgain({{ $item->product->id }}, {{ $item->id }}, {{ $item->option_id ?? 'null' }})">

                                    <svg fill="none" stroke="black" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M3 3h2l3 12h10l3-8H6"></path>
                                    </svg>

                                    شراء مرة أخرى
                                </a>
                            @endif

                        </div>

                    </div>
                @endforeach

            </div>
        @endforeach
    @endif

    <a href="/" class="back-btn">الرجوع للصفحة الرئيسية</a>

</div>

<script>
function buyAgain(product_id, item_id, option_id) {
    let qty = document.getElementById("qty_" + item_id).value;

    fetch("/cart/add", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            product_id: product_id,
            option_id: option_id,
            qty: qty
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("تم إضافة المنتج إلى السلة");
    });
}
</script>

</body>
</html>
