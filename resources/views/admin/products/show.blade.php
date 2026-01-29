<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name_ar }}</title>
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

        .product-img {
            width: 100%;
            height: 300px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 26px;
            color: #000;
            text-align: center;
        }

        .price {
            text-align: center;
            font-size: 22px;
            color: #000;
            font-weight: bold;
            margin: 10px 0;
        }

        .desc {
            font-size: 16px;
            color: #444;
            line-height: 1.8;
            text-align: center;
            margin-bottom: 20px;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            font-size: 15px;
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
            margin-bottom: 15px;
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
        }

        #cart-popup {
            display: none;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            border: 2px solid #FFD700;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 9999;
            text-align: center;
            width: 300px;
        }

        #cart-popup a, #cart-popup button {
            display: block;
            margin: 8px 0;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        #cart-popup .checkout-btn {
            background: #000;
            color: #FFD700;
        }

        #cart-popup .continue-btn {
            background: #FFD700;
            color: #000;
            border: 2px solid #000;
        }
    </style>
</head>

<body>

<div class="container">

    {{-- ✔ الصورة من الرابط مباشرة --}}
    <img src="{{ $product->image }}" class="product-img">

    {{-- ✔ الاسم العربي --}}
    <h1>{{ $product->name_ar }}</h1>

    {{-- ✔ السعر بدون إضافة ضريبة لأنه شامل أصلاً --}}
    <div class="price">
        السعر: <span id="price">{{ number_format($product->price, 2) }}</span> ريال
    </div>

    <div class="desc">
        {{ $product->description ?? 'لا يوجد وصف لهذا المنتج.' }}
    </div>

    @if($product->options && $product->options->count() > 0)
        <label>اختر الخيار</label>
        <select id="option">
            @foreach($product->options as $opt)
                <option value="{{ $opt->id }}" data-price="{{ $opt->price }}">
                    {{ $opt->name }} (+{{ $opt->price }} ريال)
                </option>
            @endforeach
        </select>
    @else
        <input type="hidden" id="option" value="0" data-price="0">
    @endif

    <label>الكمية</label>
    <input type="number" id="qty" value="1" min="1">

    <a href="#" class="btn" onclick="addToCart()">إضافة إلى السلة</a>

    <a href="https://wa.me/966504220685?text=مرحباً، أريد الاستفسار عن المنتج: {{ $product->name_ar }}"
       class="btn">
        تواصل عبر واتساب
    </a>

    <a href="/" class="back-btn">الرجوع للصفحة الرئيسية</a>

</div>

<div id="cart-popup">
    <div style="font-size:18px; margin-bottom:15px;">✔ تمت إضافة المنتج للسلة</div>

    <a href="/checkout" class="checkout-btn">إتمام الشراء</a>

    <button class="continue-btn" onclick="hideCartPopup()">متابعة التسوق</button>
</div>

<script>

    let basePrice = Number({{ $product->price }});

    function updatePrice() {
        let optionSelect = document.getElementById('option');
        let extra = parseFloat(optionSelect.selectedOptions[0].dataset.price || 0);
        let qty = parseInt(document.getElementById('qty').value);

        let total = (basePrice + extra) * qty;

        document.getElementById('price').innerText = total.toFixed(2);
    }

    document.getElementById('option').addEventListener('change', updatePrice);
    document.getElementById('qty').addEventListener('input', updatePrice);

    function addToCart() {
        let optionSelect = document.getElementById('option');
        let optionId = optionSelect.value;
        let qty = document.getElementById('qty').value;

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                product_id: {{ $product->id }},
                option_id: optionId,
                qty: qty
            })
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById("cart-popup").style.display = "block";
        });
    }

    function hideCartPopup() {
        document.getElementById("cart-popup").style.display = "none";
    }
</script>

</body>
</html>
