<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة رقم {{ $order->id }}</title>

    <style>
        @font-face {
            font-family: 'cairo-bold';
            src: url('{{ storage_path("fonts/Cairo-Bold.ttf") }}') format('truetype');
            font-weight: bold;
        }

        body {
            font-family: 'cairo-bold', sans-serif;
            font-weight: bold;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .invoice-box {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            border-right: 6px solid #C9A200;
            border-left: 6px solid #C9A200;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #000;
            font-size: 26px;
        }

        .info {
            margin-bottom: 25px;
            line-height: 1.9;
            font-size: 16px;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #C9A200;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        th {
            background: #C9A200;
            color: #000;
            font-weight: bold;
        }

        .qr-box {
            text-align: center;
            margin-top: 30px;
        }

        .qr-box img {
            width: 180px;
            height: 180px;
        }

        .company-logo {
            text-align: center;
            margin-bottom: 15px;
        }

        .company-logo img {
            height: 120px;
        }

        .company-info {
            text-align: center;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .location-btn {
            display: inline-block;
            margin-top: 12px;
            background: #C9A200;
            color: #000;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
        }
    </style>
</head>

<body>

<div class="invoice-box">

    <!-- شعار المؤسسة -->
    <div class="company-logo">
        <img src="{{ asset('storage/logo.png') }}" alt="شعار المؤسسة">
    </div>

    <!-- بيانات المؤسسة -->
    <div class="company-info">
        <strong style="font-size: 20px;">مؤسسة محمد عايض الشمراني التجارية</strong><br>
        Mohammed Ayed Al-Shamrani Trading Est<br>
        الرقم الضريبي: 300044019100003<br>
        السجل التجاري: 1010015907<br>
        المدينة: الرياض – حي ثليم – شارع عمر المختار – مبنى 3569<br>
        ص.ب: 9654 – الرمز البريدي: 12646<br>
        المملكة العربية السعودية – الرياض – شارع الريل<br><br>

        <!-- زر الوكيشن -->
        <a href="https://www.google.com/maps/place/%D9%85%D8%A4%D8%B3%D8%B3%D8%A9+%D9%85%D8%AD%D9%85%D8%AF+%D8%B9%D8%A7%D9%8A%D8%B6+%D8%A7%D9%84%D8%B4%D9%85%D8%B1%D8%A7%D9%86%D9%8A+%D8%A7%D9%84%D8%AA%D8%AC%D8%A7%D8%B1%D9%8A%D8%A9%E2%80%AD/@24.6436794,46.7332612,17z"
           target="_blank"
           class="location-btn">
            📍 موقع المؤسسة على الخريطة
        </a>
    </div>

    <h2>فاتورة ضريبية</h2>

    <!-- بيانات العميل -->
    <div class="info">
        <strong>رقم الفاتورة:</strong> {{ $order->id }}<br>
        <strong>تاريخ الإصدار:</strong> {{ $order->created_at->format('Y-m-d H:i:s') }}<br>
        <strong>اسم العميل:</strong> {{ $order->customer_name }}<br>
        <strong>رقم الجوال:</strong> {{ $order->customer_phone }}<br>
        <strong>المدينة:</strong> {{ $order->city }}<br>
        <strong>العنوان:</strong> {{ $order->address }}
    </div>

    <!-- جدول المنتجات -->
    <table>
        <tr>
            <th>المنتج</th>
            <th>الكمية</th>
            <th>السعر بدون الضريبة</th>
            <th>قيمة الضريبة</th>
            <th>الإجمالي بدون الضريبة</th>
            <th>المجموع بعد الضريبة</th>
        </tr>

        @foreach($order->items as $item)
            @php
                $price = $item->price;
                $qty = $item->qty;
                $tax = $price * 0.15;
                $totalWithout = $price * $qty;
                $totalWith = $totalWithout + ($tax * $qty);
            @endphp

            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $qty }}</td>
                <td>{{ number_format($price, 2) }}</td>
                <td>{{ number_format($tax, 2) }}</td>
                <td>{{ number_format($totalWithout, 2) }}</td>
                <td>{{ number_format($totalWith, 2) }}</td>
            </tr>
        @endforeach
    </table>

    <!-- QR -->
    <div class="qr-box">
        <p>رمز QR متوافق مع هيئة الزكاة والضريبة والجمارك</p>

        @if($order->qr_code)
            <img 
                src="data:image/png;base64,{{ $order->qr_code }}" 
                alt="رمز QR"
                onerror="this.style.display='none';
                         document.getElementById('qr-error').style.display='block';">
        @endif

        <p id="qr-error" style="display:none; color:red; font-size:14px;">
            ⚠ لم يتم عرض صورة الباركود — قد يكون الكود غير مشفّر بصيغة Base64.
        </p>

        <p style="margin-top: 15px; font-size: 15px; color: #333;">
            سيتم التواصل معك عندما تكون الطلبية جاهزة للتسليم.
        </p>
    </div>

</div>

</body>
</html>
