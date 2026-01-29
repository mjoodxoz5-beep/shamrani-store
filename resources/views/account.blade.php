<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>معلومات حسابي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f4f4; }
        .top-bar { width: 100%; height: 6px; background: #FFD700; }
        header { background: #000; color: #FFD700; text-align: center; padding: 35px 20px; border-bottom: 5px solid #FFD700; }
        header h1 { margin: 0; font-size: 26px; font-weight: bold; }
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
        }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 2px solid #ccc;
        }
        .btn {
            background: #FFD700;
            color: #000;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #000;
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        .success {
            background:#D4EDDA;
            color:#155724;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<header>
    <h1>معلومات حسابي</h1>
</header>

<div class="box">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="/account/update" method="POST">
        @csrf

        <label>الاسم</label>
        <input type="text" name="name" value="{{ $user->name }}" required>

        <label>الإيميل</label>
        <input type="email" name="email" value="{{ $user->email }}" required>

        <label>رقم الجوال</label>
        <input type="text" name="phone" value="{{ $user->phone }}" required>

        <label>كلمة المرور الجديدة (اختياري)</label>
        <input type="password" name="password" placeholder="اتركه فارغ إذا لا تريد التغيير">

        <button class="btn" type="submit">حفظ التعديلات</button>
        <a href="/dashboard" class="btn" style="margin-top:10px;">رجوع</a>
    </form>

</div>

</body>
</html>
