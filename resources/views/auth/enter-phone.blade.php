<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول العميل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .box {
            width: 380px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #FFD700;
            color: #000;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            border: 2px solid #000;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>تسجيل دخول العميل</h2>

    <form method="POST" action="/send-code">
        @csrf

        <input type="text" name="phone" placeholder="أدخل رقم الجوال" required>

        <button type="submit">إرسال كود التحقق</button>
    </form>
</div>

</body>
</html>
        