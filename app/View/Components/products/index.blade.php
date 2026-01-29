<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Products</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2">Add Product</a>

        <table class="w-full mt-6 border">
            <tr class="bg-gray-200">
                <th class="p-2 border">Image</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Price</th>
                <th class="p-2 border">Quantity</th>
                <th class="p-2 border">Actions</th>
            </tr>

            @foreach ($products as $product)
            <tr>
                <td class="border p-2">
                    <img src="{{ asset('storage/' . $product->image) }}" width="80">
                </td>
                <td class="border p-2">{{ $product->name }}</td>
                <td class="border p-2">{{ $product->price }}</td>
                <td class="border p-2">{{ $product->quantity }}</td>
                <td class="border p-2">
                    <a href="{{ route('products.edit', $product->id) }}" class="text-blue-600">Edit</a>
                    |
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
