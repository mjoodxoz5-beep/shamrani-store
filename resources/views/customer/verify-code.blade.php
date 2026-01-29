<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تأكيد رقم الجوال</title>
</head>
<body>

<h2>أدخل كود التحقق</h2>

@if ($errors->any())
    <div style="color:red;">
        {{ $errors->first() }}
    </div>
@endif

<form action="/verify-code" method="POST">
    @csrf
    <input type="text" name="code" placeholder="أدخل الكود">
    <button type="submit">تأكيد</button>
</form>

</body>
</html>
