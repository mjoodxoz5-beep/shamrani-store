@extends('layouts.app')

@section('content')

@php use Illuminate\Support\Str; @endphp

<style>
    .container {
        max-width: 900px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        border-right: 6px solid #FFD700;
        border-left: 6px solid #FFD700;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #000;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: center;
    }

    th {
        background: #FFD700;
        color: #000;
        font-weight: bold;
    }

    .product-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #FFD700;
    }

    .btn-edit {
        background: #000;
        color: #FFD700;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-right: 5px;
    }

    .btn-show {
        background: #FFD700;
        color: #000;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-right: 5px;
        border: 2px solid #000;
    }

    .btn-delete {
        background: #ff4d4d;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .add-btn {
        display: block;
        background: #FFD700;
        color: #000;
        padding: 12px;
        text-align: center;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .import-box {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 10px;
        border: 2px dashed #FFD700;
        margin-bottom: 25px;
        text-align: center;
    }

    .import-btn {
        background: #000;
        color: #FFD700;
        padding: 10px 15px;
        border-radius: 6px;
        border: none;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }
</style>

<div class="container">

    <a href="{{ route('products.create') }}" class="add-btn">➕ إضافة منتج جديد</a>

    <div class="import-box">
        <h3>📥 استيراد المنتجات من ملف Excel</h3>

        <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required>
            <br>
            <button type="submit" class="import-btn">رفع الملف</button>
        </form>
    </div>

    <h2>جميع المنتجات</h2>

    @if($products->count() == 0)
        <p style="text-align:center; color:#777;">لا يوجد منتجات</p>
    @else

        <table>
            <tr>
                <th>الصورة</th>
                <th>الاسم (AR)</th>
                <th>الاسم (EN)</th>
                <th>تحكم</th>
            </tr>

            @foreach($products as $product)
                <tr>
                    <td>
                        @if(Str::startsWith(trim($product->image), 'http'))
                            <img src="{{ trim($product->image) }}" class="product-img">
                        @else
                            <img src="{{ asset('storage/' . trim($product->image)) }}" class="product-img">
                        @endif
                    </td>

                    <td>{{ $product->name_ar }}</td>

                    <td>{{ $product->name_en }}</td>

                    <td>
                        <a href="{{ route('admin.products.show', $product->id) }}" class="btn-show">عرض</a>

                        <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">تعديل</a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </table>

    @endif

</div>

@endsection
