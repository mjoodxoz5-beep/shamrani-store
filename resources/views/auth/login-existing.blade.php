<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول العميل</title>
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
        }

        header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
        }

        .box {
            background: white;
            width: 90%;
            max-width: 450px;
            margin: 40px auto;
            padding: 25px;
            border-radius: 12px;
            border-right: 6px solid #FFD700;
            border-left: 6px solid #FFD700;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            color: #000;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 2px solid #ccc;
            font-size: 15px;
        }

        .btn {
            width: 100%;
            background: #FFD700;
            color: #000;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
            display: block;
            text-align: center;
            margin-top: 10px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<header>
    <h1>تسجيل دخول العميل</h1>
</header>

<div class="box">

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login-existing">
        @csrf

        <label>الإيميل</label>
        <input type="email" name="email" required>

        <label>كلمة المرور</label>
        <input type="password" name="password" required>

        <button class="btn">دخول</button>
    </form>

    <a href="/login-new" class="btn" style="margin-top:15px;background:#000;color:#FFD700;border-color:#FFD700;">
        تسجيل دخول جديد
    </a>

</div>

</body>
</html>
