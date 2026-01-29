<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إتمام الطلب</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family:'Segoe UI';
            background:#fff;
            margin:0;
            color:#000;
        }

        .top-bar {
            width:100%;
            height:6px;
            background:#C9A200;
        }

        .container {
            max-width:900px;
            margin:35px auto;
            background:#fff;
            padding:30px;
            border-radius:14px;
            border:2px solid #C9A200;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            text-align:center;
            margin-bottom:10px;
            font-size:30px;
            color:#000;
            font-weight:bold;
        }

        .title-line {
            width:90px;
            height:4px;
            background:#C9A200;
            margin:10px auto 30px;
            border-radius:4px;
        }

        .section-title {
            font-size:22px;
            font-weight:bold;
            margin:25px 0 10px;
            color:#000;
            border-right:5px solid #C9A200;
            padding-right:10px;
        }

        .input-group {
            margin-bottom:18px;
        }

        label {
            display:block;
            margin-bottom:6px;
            font-size:15px;
            color:#000;
            font-weight:bold;
        }

        input, textarea, select {
            width:100%;
            padding:12px;
            border-radius:8px;
            border:2px solid #C9A200;
            background:#fff;
            color:#000;
            font-size:15px;
        }

        textarea {
            height:90px;
        }

        .summary-box {
            background:#fff;
            padding:20px;
            border-radius:12px;
            border:2px solid #C9A200;
            margin-top:10px;
        }

        .summary-item {
            display:flex;
            justify-content:space-between;
            padding:10px 0;
            border-bottom:1px solid #eee;
        }

        .summary-item:last-child {
            border-bottom:none;
        }

        .product-item {
            padding:10px 0;
            border-bottom:1px solid #eee;
            font-size:16px;
        }

        .payment-note {
            background:#fff;
            border:2px solid #C9A200;
            padding:15px;
            border-radius:10px;
            margin-top:10px;
            font-size:16px;
            font-weight:bold;
            color:#000;
            text-align:center;
        }

        .btn-submit {
            display:block;
            background:#C9A200;
            color:#000;
            padding:15px;
            text-align:center;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
            margin-top:30px;
            font-size:18px;
            border:2px solid #000;
            transition:0.2s;
        }

        .btn-submit:hover {
            background:#B38F00;
        }

        .back-btn {
            display:block;
            background:#000;
            color:#C9A200;
            padding:12px;
            text-align:center;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
            margin-top:15px;
            font-size:17px;
            border:2px solid #C9A200;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="container">

    <h1>إتمام الطلب</h1>
    <div class="title-line"></div>

    <form action="/checkout/submit" method="POST">
        @csrf

        <!-- بيانات العميل -->
        <div class="section-title">بيانات العميل</div>

        <div class="input-group">
            <label>الاسم الكامل</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-group">
            <label>رقم الجوال</label>
            <input type="text" name="phone" required>
        </div>

        <div class="input-group">
            <label>المدينة</label>
            <input type="text" name="city" required>
        </div>

        <div class="input-group">
            <label>العنوان</label>
            <input type="text" name="address" required>
        </div>

        <div class="input-group">
            <label>ملاحظات (اختياري)</label>
            <textarea name="notes"></textarea>
        </div>

        <!-- تفاصيل المنتجات -->
        <div class="section-title">تفاصيل المنتجات</div>

        <div class="summary-box">
            @foreach($cart as $item)
                <div class="product-item">
                    <span style="font-weight:bold;">
                        {{ $item['name'] }}
                    </span>

                    @if(!empty($item['option_name']))
                        <span style="color:#555;"> - {{ $item['option_name'] }}</span>
                    @endif

                    <span style="float:left; color:#000;">
                        × {{ $item['qty'] }}
                    </span>
                </div>
            @endforeach
        </div>

        <!-- ملخص الطلب -->
        <div class="section-title">ملخص الطلب</div>

        <div class="summary-box">
            @php
                $total = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
                $vat = $total * 0.15;
                $final = $total + $vat;
            @endphp

            <div class="summary-item">
                <span>المجموع:</span>
                <span>{{ number_format($total, 2) }} ريال</span>
            </div>

            <div class="summary-item">
                <span>ضريبة القيمة المضافة (15%):</span>
                <span>{{ number_format($vat, 2) }} ريال</span>
            </div>

            <div class="summary-item" style="font-size:20px; font-weight:bold; color:#000;">
                <span>الإجمالي النهائي:</span>
                <span>{{ number_format($final, 2) }} ريال</span>
            </div>
        </div>

        <!-- خيار الدفع الثابت -->
        <input type="hidden" name="payment_method" value="cod">
        <div class="payment-note">
            طريقة الدفع: الدفع عند الاستلام من مقر المؤسسة (لا يوجد توصيل)
        </div>

        <a class="btn-submit" onclick="this.closest('form').submit()">إتمام الطلب</a>
        <a href="/cart" class="back-btn">الرجوع للسلة</a>

    </form>

</div>

</body>
</html>
