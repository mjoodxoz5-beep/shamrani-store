<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- الخطوط -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- ملفات CSS و JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            margin: 0;
        }

        header {
            background: #000;
            color: #FFD700;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }

        .content-area {
            padding: 25px;
        }
    </style>
</head>

<body>

    <!-- شريط علوي -->
    <header>
        لوحة التحكم
    </header>

    <!-- قائمة التنقل إذا موجودة -->
    @includeIf('layouts.navigation')

    <!-- المحتوى -->
    <div class="content-area">
        @yield('content')
    </div>

</body>
</html>
