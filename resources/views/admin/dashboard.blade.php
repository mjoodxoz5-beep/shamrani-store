<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            background:#eef1f5;
            font-family:'Segoe UI';
            margin:0;
        }

        .header {
            background:#1a73e8;
            padding:15px;
            color:white;
            font-size:20px;
            text-align:center;
        }

        .container {
            padding:30px;
        }

        .box {
            background:white;
            padding:20px;
            border-radius:10px;
            margin-bottom:20px;
            box-shadow:0 3px 8px rgba(0,0,0,0.1);
        }

        a {
            color:#1a73e8;
            font-weight:bold;
            text-decoration:none;
        }
    </style>
</head>

<body>

<div class="header">لوحة تحكم المدير</div>

<div class="container">

    <div class="box">
        <h3>إدارة المنتجات</h3>
        <a href="/products">عرض المنتجات</a>
    </div>

    <div class="box">
        <h3>العملاء</h3>
        <a href="/admin/customers">عرض جميع العملاء</a>
    </div>

</div>

</body>
</html>
