<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'تسجيل الدخول' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- خطوط وستايلات -->
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        main {
            padding: 30px;
        }
    </style>
</head>
<body>

    <main>
        {{ $slot }}
    </main>

</body>
</html>
