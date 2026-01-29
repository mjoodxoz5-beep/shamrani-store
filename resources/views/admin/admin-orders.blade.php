<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جميع الطلبات</title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #eef1f5;
            margin: 0;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #1a73e8;
            color: white;
        }

        tr:hover {
            background: #f5f5f5;
        }

        a {
            color: #1a73e8;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h2>جميع الطلبات</h2>

    <table>
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>اسم العميل</th>
                <th>الجوال</th>
                <th>المدينة</th>
                <th>المجموع</th>
                <th>تاريخ الطلب</th>
                <th>عرض</th>
            </tr>
        </thead>

        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_phone }}</td>
                    <td>{{ $order->city }}</td>
                    <td>{{ $order->total }} ريال</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>

                    <!-- 🔥 التعديل هنا: استخدام route بدلاً من الرابط المباشر -->
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}">
                            عرض
                        </a>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
