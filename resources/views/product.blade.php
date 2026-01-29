<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name_en }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
        }

        .product-img {
            width: 100%;
            height: 330px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 26px;
            color: #000;
            text-align: center;
        }

        .desc {
            font-size: 15px;
            color: #444;
            line-height: 1.7;
            text-align: center;
            margin: 20px 0;
        }

        .btn {
            display: block;
            padding: 10px;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 12px;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
            border: 2px solid #000;
        }

        .btn.whatsapp {
            background: #FFD700;
            color: #000;
        }

        .btn.back {
            background: #000;
            color: #FFD700;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- ✔ الصورة --}}
    <img src="{{ $product->image }}" class="product-img">

    {{-- ✔ الاسم الإنجليزي --}}
    <h1>{{ $product->name_en }}</h1>

    {{-- ✔ الوصف --}}
    <div class="desc">
        {{ $product->description ?? 'No description available.' }}
    </div>

    {{-- ✔ زر واتساب فقط --}}
    <a href="https://wa.me/966504220685?text=Hello, I want to ask about: {{ $product->name_en }}"
       class="btn whatsapp">طلب عرض سعر عبر واتساب</a>

    <a href="/" class="btn back">الرجوع للصفحة الرئيسية</a>

</div>

</body>
</html>
