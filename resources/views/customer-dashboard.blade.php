<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حسابي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        .box {
            background: white;
            margin: 40px auto;
            padding: 25px;
            width: 90%;
            max-width: 450px;
            border-radius: 12px;
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 15px;
            color: #000;
        }

        .info {
            font-size: 18px;
            margin-bottom: 10px;
            color: #333;
        }

        .btn {
            background: #FFD700;
            color: #000;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>مرحباً {{ $customer->name }}</h2>

    <div class="info">رقم الجوال: {{ $customer->phone }}</div>

    <a href="/" class="btn">العودة للمتجر</a>
</div>

</body>
</html>
