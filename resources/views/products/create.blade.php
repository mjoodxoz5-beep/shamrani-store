<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Product</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label>Name</label>
                <input type="text" name="name" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Description</label>
                <textarea name="description" class="border p-2 w-full"></textarea>
            </div>

            <div class="mt-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="border p-2 w-full">
            </div>

            <div class="mt-3">
                <label>Image</label>
                <input type="file" name="image" class="border p-2 w-full">
            </div>

            <button class="mt-4 bg-blue-600 text-white px-4 py-2">Save</button>
        </form>
    </div>
</x-app-layout>
