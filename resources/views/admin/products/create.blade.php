@extends('layouts.app')

@section('content')

<h2 style="margin-bottom: 20px;">إضافة منتج جديد</h2>

@if(session('success'))
    <div style="color: green; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>اسم المنتج</label>
    <input type="text" name="name" required style="width:100%; padding:10px; margin-bottom:15px;">

    <label>الوصف</label>
    <textarea name="description" style="width:100%; padding:10px; margin-bottom:15px;"></textarea>

    <label>صورة المنتج</label>
    <input type="file" name="image" style="margin-bottom:20px;">

    <button type="submit"
            style="padding:12px 20px; background:#000; color:#FFD700; border:none; cursor:pointer; font-weight:bold;">
        إضافة المنتج
    </button>
</form>

@endsection
