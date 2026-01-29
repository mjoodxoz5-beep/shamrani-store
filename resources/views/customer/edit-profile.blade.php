<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بياناتي</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Segoe UI';
            background:#f7f7f7;
            margin:0;
        }

        .top-bar {
            width:100%;
            height:6px;
            background:#FFD700;
        }

        .container {
            max-width:750px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:14px;
            border-right:7px solid #FFD700;
            border-left:7px solid #FFD700;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        h1 {
            text-align:center;
            font-size:28px;
            font-weight:bold;
            color:#222;
        }

        .title-line {
            width:80px;
            height:4px;
            background:#FFD700;
            margin:10px auto 30px;
            border-radius:4px;
        }

        label {
            font-size:16px;
            font-weight:bold;
            color:#333;
        }

        input {
            width:100%;
            padding:12px;
            margin-top:8px;
            margin-bottom:20px;
            border-radius:10px;
            border:1px solid #ccc;
            font-size:16px;
        }

        .btn {
            background:#FFD700;
            color:#000;
            padding:14px;
            text-align:center;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
            border:2px solid #000;
            display:block;
            width:100%;
            transition:0.2s;
        }

        .btn:hover {
            background:#e6c200;
        }

        .back-btn {
            margin-top:15px;
            background:#000;
            color:#FFD700;
            border:2px solid #FFD700;
        }

        .back-btn:hover {
            background:#222;
        }
    </style>
</head>

<body>

<div class="top-bar"></div>

<div class="container">

    <h1>تعديل بياناتي</h1>
    <div class="title-line"></div>

    <form action="/edit-profile" method="POST">
        @csrf

        <label>الاسم</label>
        <input type="text" name="name" value="{{ $customer->name }}" required>

        <label>رقم الجوال</label>
        <input type="text" name="phone" value="{{ $customer->phone }}" required>

        <button class="btn">حفظ التعديلات</button>
    </form>

    <a href="/customer-dashboard" class="btn back-btn">الرجوع لحسابي</a>

</div>

</body>
</html>
