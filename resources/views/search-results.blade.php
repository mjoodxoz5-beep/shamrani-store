<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نتائج البحث</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        header {
            background: #000;
            color: #FFD700;
            text-align: center;
            padding: 30px 20px;
            border-bottom: 5px solid #FFD700;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        .results {
            padding: 30px 20px;
            text-align: center;
        }

        .results h2 {
            font-size: 24px;
            color: #000;
            margin-bottom: 15px;
            display: inline-block;
            border-bottom: 4px solid #FFD700;
            padding-bottom: 5px;
        }

        .grid {
            display: grid;
            gap: 20px;
            margin-top: 25px;
            grid-template-columns: repeat(4, 1fr);
        }

        @media (max-width: 1100px) {
            .grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 700px) {
            .grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .card {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-bottom: 4px solid #FFD700;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: contain;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .desc {
            font-size: 19px;
            font-weight: 800;
            color: #000;
            margin-bottom: 8px;
        }

        .price {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin-bottom: 10px;
        }

        .btn {
            background: #FFD700;
            color: #000;
            padding: 8px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            display: block;
            border: 2px solid #000;
        }
    </style>
</head>

<body>

<header>
    <h1>نتائج البحث عن: "{{ $query }}"</h1>
</header>

<div class="results">

    @if($products->count())
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">

                    {{-- ✅ عرض الصورة بشكل صحيح --}}
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="صورة المنتج">
                    @else
                        <img src="/placeholder.png" alt="لا توجد صورة">
                    @endif

                    {{-- ✅ عرض الاسم العربي أو الإنجليزي --}}
                    <div class="desc">{{ $product->name_ar ?? $product->name_en }}</div>

                    {{-- ✅ عرض السعر --}}
                    <div class="price">
                        {{ number_format($product->price_with_vat ?? $product->price * 1.15, 2) }} ريال
                    </div>

                    <a href="/product/{{ $product->id }}" class="btn">عرض المنتج</a>
                </div>
            @endforeach
        </div>
    @else
        <p>لا توجد منتجات مطابقة للبحث.</p>
    @endif

</div>

</body>
</html>
