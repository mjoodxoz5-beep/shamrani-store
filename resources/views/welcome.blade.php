<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مؤسسة محمد عايض الشمراني التجارية</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .top-bar {
            width: 100%;
            height: 6px;
            background: #FFD700;
        }

        header {
            background: #000;
            color: #FFD700;
            text-align: center;
            padding: 35px 20px;
            border-bottom: 5px solid #FFD700;
            position: relative;
        }

        header img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        header p {
            margin: 5px 0 0;
            font-size: 15px;
            color: #fff;
        }

        .user-name {
            position: absolute;
            top: 15px;
            right: 20px;
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .header-buttons {
            margin-top: 18px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .header-buttons a {
            background: #FFD700;
            color: #000;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
        }

        .search-box {
            margin: 25px auto 10px;
            text-align: center;
        }

        .search-box input {
            width: 60%;
            max-width: 400px;
            padding: 12px;
            border-radius: 8px;
            border: 2px solid #FFD700;
            font-size: 16px;
            outline: none;
        }

        .search-box button {
            padding: 12px 18px;
            background: #FFD700;
            border: 2px solid #000;
            color: #000;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        .products {
            padding: 30px 20px;
            text-align: center;
        }

        .products h2 {
            font-size: 26px;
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
        }

        .desc {
            font-size: 19px;
            font-weight: 800;
            color: #000;
            margin-bottom: 8px;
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

        .section-box {
            background: white;
            margin: 25px;
            padding: 25px;
            border-radius: 12px;
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .section-box h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 15px;
            color: #000;
        }

        .section-box p {
            text-align: center;
            font-size: 16px;
            color: #444;
            line-height: 1.8;
        }

        .location-btn {
            display: inline-block;
            margin-top: 15px;
            background: #FFD700;
            color: #000;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
        }

        .whatsapp-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #25D366;
            color: white;
            padding: 15px 18px;
            border-radius: 50%;
            font-size: 24px;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<header>

    @if(session()->has('customer_id'))
        <a href="/account" class="user-name">
            <span>مرحباً، {{ session('customer_name') }}</span>
            <span style="font-size:20px;">👤</span>
        </a>
    @endif

    <img src="/logo.png" alt="شعار المؤسسة">
    <h1>مؤسسة محمد عايض الشمراني التجارية</h1>

    <p>MOHAMMED AYED AL-SHAMRANI TRADING EST</p>

    <div class="header-buttons">

        @if(!session()->has('customer_id'))
            <a href="/customer-login">تسجيل الدخول</a>
        @else
            <a href="/dashboard">حسابي</a>
        @endif

        <!-- ❌ تمت إزالة سلة المشتريات -->
        <!-- ❌ تمت إزالة مشترياتي -->

    </div>
</header>

<div class="search-box">
    <form action="/search" method="GET">
        <input type="text" name="q" placeholder="ابحث عن منتج مثل: سنفرة، دهانات، أدوات..." required>
        <button type="submit">بحث</button>
    </form>
</div>

<div class="products">
    <h2>منتجاتنا</h2>

    <div class="grid">
        @foreach ($products as $product)
            <div class="card">

                <img src="{{ $product->image }}" alt="صورة المنتج">

                <div class="desc">{{ $product->name_en }}</div>

                <a href="/product/{{ $product->id }}" class="btn">عرض المنتج</a>
            </div>
        @endforeach
    </div>
</div>

<div class="section-box">
    <h2>من نحن</h2>
    <p>
        مؤسسة محمد عايض الشمراني التجارية تقدم حلولًا موثوقة في مجال مواد البناء،
        مع التزام كامل بالجودة وتوفير منتجات معتمدة تلبي احتياجات العملاء.
        نحرص على تقديم تجربة شراء سهلة وواضحة عبر متجرنا الإلكتروني،
        ونسعى دائمًا لتقديم خدمة راقية وأسعار تنافسية تعكس قيم مؤسستنا.
    </p>
</div>

<div class="section-box">
    <h2>سياسة الخصوصية</h2>
    <p>
        نحرص على حماية خصوصية عملائنا، ويتم استخدام المعلومات المقدمة فقط لغرض معالجة الطلبات
        والتواصل عند الحاجة، مع ضمان عدم مشاركتها مع أي جهة خارجية دون مبرر نظامي أو خدمة لازمة لإتمام الطلب.
    </p>
</div>

<div class="section-box">
    <h2>تواصل معنا</h2>
    <p>
        الرياض – حي ثليم<br>
        الجوال: 0504220685<br>
        البريد: kte_karbala@hotmail.com<br>
        أوقات العمل:<br>
        7:30 صباحًا – 11:00 صباحًا<br>
        3:30 مساءً – 7:00 مساءً
    </p>

    <a href="https://www.google.com/maps/place/..." target="_blank" class="location-btn">
        📍 موقعنا على الخريطة
    </a>
</div>

<a href="https://wa.me/966504220685?text=مرحباً، لدي استفسار بخصوص منتجاتكم"
   class="whatsapp-btn">💬</a>

</body>
</html>
