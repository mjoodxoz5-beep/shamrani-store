<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حسابي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f4f4; }

        .header-bar {
            background: #000;
            color: #FFD700;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid #FFD700;
        }

        .header-title {
            font-size: 20px;
            font-weight: bold;
        }

        .header-user {
            font-size: 16px;
            color: #fff;
            font-weight: normal;
        }

        .box {
            background: white;
            width: 90%;
            max-width: 500px;
            margin: 40px auto;
            padding: 25px;
            border-radius: 12px;
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .btn {
            display: block;
            background: #FFD700;
            color: #000;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
            margin: 10px 0;
        }
    </style>
</head>

<body>

<!-- الهيدر -->
<div class="header-bar">
    <div class="header-title">حسابي</div>
    <div class="header-user">مرحبا، {{ session('customer_name') }}</div>
</div>

<!-- الصندوق -->
<div class="box">

    <a href="/" class="btn">المتجر</a>
    <a href="/orders" class="btn">مشترياتي</a>
    <a href="/account" class="btn">معلومات حسابي</a>
    <a href="/logout" class="btn" style="background:#000;color:#FFD700;border-color:#FFD700;">تسجيل خروج</a>

</div>

</body>
</html>
