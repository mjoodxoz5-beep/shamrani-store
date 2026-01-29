<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جميع العملاء</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body { font-family: 'Segoe UI'; background:#f4f4f4; margin:0; padding:20px; }
        table { width:100%; border-collapse: collapse; background:white; }
        th, td { padding:12px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#1a73e8; color:white; }
        h2 { text-align:center; margin-bottom:20px; }
    </style>
</head>

<body>

<h2>جميع العملاء</h2>

<table>
    <thead>
        <tr>
            <th>الاسم</th>
            <th>الجوال</th>
            <th>البريد</th>
            <th>تاريخ التسجيل</th>
        </tr>
    </thead>

    <tbody>
        @foreach($customers as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->phone }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->created_at->format('Y-m-d') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
