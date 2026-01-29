<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول المدير</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            background:#f0f2f5;
            font-family:'Segoe UI';
            margin:0;
        }

        .login-box {
            width:380px;
            margin:80px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            text-align:center;
        }

        h2 {
            margin-bottom:25px;
            color:#333;
        }

        input {
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border-radius:8px;
            border:1px solid #ccc;
            font-size:16px;
        }

        button {
            width:100%;
            padding:12px;
            background:#1a73e8;
            color:white;
            border:none;
            border-radius:8px;
            font-size:17px;
            cursor:pointer;
        }

        button:hover {
            background:#155fc0;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>تسجيل دخول المدير</h2>

    <form method="POST" action="/admin-login">
        @csrf

        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button type="submit">دخول</button>
    </form>
</div>

</body>
</html>
