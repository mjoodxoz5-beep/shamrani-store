<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الطلب</title>
    <style>
        body {
            font-family:'Segoe UI';
            background:#eef1f5;
            padding:20px;
            margin:0;
        }

        .box {
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 3px 8px rgba(0,0,0,0.1);
            max-width:900px;
            margin:auto;
        }

        h2 { margin-bottom:20px; }

        table {
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
            background:white;
        }

        th, td {
            padding:12px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        th {
            background:#1a73e8;
            color:white;
        }

        .product-img {
            width:70px;
            height:70px;
            border-radius:8px;
            object-fit:contain;
            margin-bottom:5px;
            border:1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>تفاصيل الطلب رقم {{ $order->id }}</h2>

    <p><strong>اسم العميل:</strong> {{ $order->customer_name }}</p>
    <p><strong>الجوال:</strong> {{ $order->customer_phone }}</p>
    <p><strong>المدينة:</strong> {{ $order->city }}</p>
    <p><strong>المجموع:</strong> {{ $order->total }} ريال</p>
    <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>

    <h3>المنتجات:</h3>

    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الإجمالي</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->items as $item)
                <tr>

                    <td>
                        {{-- ✔ عرض الصورة من الرابط مباشرة --}}
                        @if($item->product && $item->product->image)
                            <img src="{{ $item->product->image }}" class="product-img" alt="صورة المنتج">
                        @endif
                        <br>

                        {{-- ✔ عرض الاسم العربي --}}
                        {{ $item->product->name_ar ?? 'منتج محذوف' }}
                    </td>

                    <td>{{ $item->price }} ريال</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ $item->total }} ريال</td>

                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
