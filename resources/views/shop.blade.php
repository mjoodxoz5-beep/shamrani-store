<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>المتجر</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family:'Segoe UI', sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:20px;
        }

        .container {
            max-width:900px;
            margin:auto;
        }

        .product {
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:15px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        .product img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            display:block;
            margin-bottom:12px;
        }

        .product h3 {
            margin:0 0 10px;
            font-size:20px;
            font-weight:bold;
        }

        .btn {
            background:#FFD700;
            color:#000;
            padding:10px 15px;
            border-radius:8px;
            font-weight:bold;
            border:2px solid #000;
            text-decoration:none;
            display:inline-block;
        }
    </style>
</head>

<body>

<div class="container">

    <h1 style="text-align:center; margin-bottom:25px;">المتجر</h1>

    @foreach($products as $product)
        <div class="product">

            {{-- ✔ الصورة من الرابط مباشرة --}}
            <img src="{{ $product->image }}" alt="Product Image">

            {{-- ✔ الاسم الإنجليزي --}}
            <h3>{{ $product->name_en }}</h3>

            {{-- ❌ السعر تمت إزالته --}}

            <a href="/product/{{ $product->id }}" class="btn">عرض المنتج</a>
        </div>
    @endforeach

</div>

</body>
</html>
