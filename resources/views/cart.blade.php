<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة المشتريات</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
        }

        h1 {
            margin: 0 0 20px 0;
            font-size: 26px;
            color: #000;
            text-align: center;
        }

        .item {
            display: flex;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
            margin-bottom: 10px;
            align-items: center;
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-img {
            width: 90px;
            height: 90px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #FFD700;
        }

        .item-details {
            flex: 1;
        }

        .item-title {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }

        .item-info {
            font-size: 15px;
            color: #444;
            margin-top: 5px;
            line-height: 1.7;
        }

        .delete-btn {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #e60000;
        }

        .empty {
            text-align: center;
            padding: 40px;
            font-size: 20px;
            color: #777;
        }

        .btn {
            display: block;
            background: #FFD700;
            color: #000;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }

        .test-btn {
            display: block;
            background: #000;
            color: #FFD700;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            border: 2px solid #FFD700;
        }

        .back-btn {
            display: block;
            background: #000;
            color: #FFD700;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>سلة المشتريات</h1>

    @if(count($cart) == 0)

        <div class="empty">السلة فارغة</div>

    @else

        @foreach($cart as $item)
            <div class="item">

                <img src="{{ asset('storage/' . $item['image']) }}" class="item-img">

                <div class="item-details">
                    <div class="item-title">{{ $item['name'] }}</div>

                    <div class="item-info">
                        @if($item['option_name'])
                            الخيار: {{ $item['option_name'] }} <br>
                        @endif

                        سعر القطعة: {{ $item['price'] }} ريال <br>
                        الكمية: {{ $item['qty'] }} <br>
                        المجموع: {{ $item['price'] * $item['qty'] }} ريال
                    </div>
                </div>

                <!-- زر الحذف -->
                <form action="{{ route('cart.remove') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                    <input type="hidden" name="option_id" value="{{ $item['option_id'] }}">
                    <button type="submit" class="delete-btn">حذف</button>
                </form>

            </div>
        @endforeach

        <a href="/checkout" class="btn">متابعة لإتمام الطلب</a>

        <!-- زر إنشاء طلب تجريبي -->
        <a href="/test-order" class="test-btn">إنشاء طلب تجريبي</a>

    @endif

    <a href="/" class="back-btn">الرجوع للصفحة الرئيسية</a>

</div>

</body>
</html>
