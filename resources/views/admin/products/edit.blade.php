@extends('layouts.app')

@section('content')

<h2 style="margin-bottom: 20px;">تعديل المنتج</h2>

@if(session('success'))
    <div style="color: green; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>اسم المنتج</label>
    <input type="text" name="name" value="{{ $product->name }}" required
           style="width:100%; padding:10px; margin-bottom:15px;">

    <label>الوصف</label>
    <textarea name="description" style="width:100%; padding:10px; margin-bottom:15px;">{{ $product->description }}</textarea>

    <label>السعر الأساسي</label>
    <input type="number" name="price" step="0.01" value="{{ $product->price }}" required
           style="width:100%; padding:10px; margin-bottom:15px;">

    <label>الصورة الحالية</label><br>
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" width="120"
             style="border-radius:8px; border:2px solid #FFD700; margin-bottom:15px;">
    @else
        <div style="margin-bottom:15px;">لا توجد صورة حالية.</div>
    @endif
    <br>

    <label>تغيير الصورة (اختياري)</label>
    <input type="file" name="image" style="margin-bottom:20px;">

    <hr style="margin:25px 0;">

    <h3 style="margin-bottom: 15px;">خيارات المنتج الحالية</h3>

    @if($product->options && $product->options->count())
        @foreach($product->options as $opt)
            <div class="option-row" style="margin-bottom: 10px; border:1px solid #eee; padding:10px; border-radius:8px;">
                <label>اسم الخيار</label>
                <input type="text"
                       name="options_existing[{{ $opt->id }}][name]"
                       value="{{ $opt->name }}"
                       style="padding:10px; width:48%; margin-left:2%; margin-bottom:8px;">

                <label>السعر</label>
                <input type="number"
                       name="options_existing[{{ $opt->id }}][price]"
                       value="{{ $opt->price }}"
                       step="0.01"
                       style="padding:10px; width:48%; margin-bottom:8px;">

                <br>

                <label>
                    <input type="checkbox" name="delete_options[]" value="{{ $opt->id }}">
                    حذف هذا الخيار
                </label>
            </div>
        @endforeach
    @else
        <div style="margin-bottom:10px; color:#777;">لا توجد خيارات حالية لهذا المنتج.</div>
    @endif

    <hr style="margin:25px 0;">

    <h3 style="margin-bottom: 15px;">إضافة خيارات جديدة</h3>

    <div id="new-options"></div>

    <button type="button" onclick="addNewOption()"
            style="margin-top: 10px; padding:10px 15px; background:#FFD700; border:none; cursor:pointer;">
        إضافة خيار جديد
    </button>

    <br><br>

    <button type="submit"
            style="padding:12px 20px; background:#000; color:#FFD700; border:none; cursor:pointer; font-weight:bold;">
        حفظ التعديلات
    </button>

</form>

<script>
let newOptionIndex = 0;

function addNewOption() {
    const container = document.getElementById('new-options');
    const row = document.createElement('div');
    row.classList.add('option-row');
    row.style.marginBottom = "10px";

    row.innerHTML = `
        <input type="text"
               name="options_new[${newOptionIndex}][name]"
               placeholder="اسم الخيار"
               required
               style="padding:10px; width:48%; margin-left:2%;">
        <input type="number"
               name="options_new[${newOptionIndex}][price]"
               placeholder="السعر لهذا الخيار"
               step="0.01"
               required
               style="padding:10px; width:48%;">
    `;

    container.appendChild(row);
    newOptionIndex++;
}
</script>

@endsection
