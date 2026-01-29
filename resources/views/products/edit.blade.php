<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Product</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label>Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Description</label>
                <textarea name="description" class="border p-2 w-full">{{ $product->description }}</textarea>
            </div>

            <div class="mt-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Quantity</label>
                <input type="number" name="quantity" value="{{ $product->quantity }}" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Image</label>
                <input type="file" name="image" class="border p-2 w-full">
                <img src="{{ asset('storage/' . $product->image) }}" width="100" class="mt-2">
            </div>

            <button class="mt-4 bg-blue-600 text-white px-4 py-2">Update</button>
        </form>
    </div>
</x-app-layout>
