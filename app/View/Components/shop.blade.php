<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Products</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <div class="bg-white shadow rounded p-4">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-40 object-cover rounded">

                    <h2 class="mt-3 font-semibold text-lg">{{ $product->name }}</h2>

                    <p class="text-gray-600 mt-1">{{ $product->price }} ريال</p>

                    <button class="mt-3 bg-blue-600 text-white px-4 py-2 w-full rounded">
                        إضافة للسلة
                    </button>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
