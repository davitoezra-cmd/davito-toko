<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - {{ $product->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
        }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

<!-- Breadcrumb -->
<div class="max-w-7xl mx-auto px-4 py-6">
    <nav class="flex items-center gap-2 text-sm text-gray-600">
        <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition">Home</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-900 font-medium">{{ $product->nama }}</span>
    </nav>
</div>

<!-- Main Product Section -->
<div class="max-w-7xl mx-auto px-4 pb-12">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <!-- Image -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-8 lg:p-12">
                <img src="{{ $product->gambar ? asset('storage/' . $product->gambar) : asset('images/no-image.png') }}" 
                     alt="{{ $product->nama }}" 
                     class="w-full h-96 object-cover rounded-2xl shadow-xl mb-4">
                
               
            </div>

            <!-- Product Info -->
            <div class="p-8 lg:p-12">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-purple-100 text-purple-600 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $product->category->nama ?? 'Kategori' }}
                    </span>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">{{ $product->nama }}</h1>

                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center gap-1">
                        ⭐⭐⭐⭐☆
                        <span class="text-gray-700 font-semibold">4.0</span>
                    </div>
                    <div class="h-4 w-px bg-gray-300"></div>
                    <span class="text-green-600 text-sm font-medium">✓ Stok: {{ $product->stok ?? 'Tersedia' }}</span>
                </div>

                <!-- Price -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 mb-6">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="text-4xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Rp {{ number_format($product->harga,0,',','.') }}
                        </span>
                        @if($product->diskon)
                        <span class="bg-red-500 text-white text-sm font-bold px-3 py-1 rounded-full">
                            HEMAT {{ $product->diskon }}%
                        </span>
                        @endif
                    </div>
                    @if($product->diskon)
                        <p class="text-gray-500 line-through text-lg">
                            Rp {{ number_format($product->harga_asli ?? $product->harga,0,',','.') }}
                        </p>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {!! nl2br(e($product->deskripsi)) !!}
                    </p>
                </div>

                <!-- Quantity & Add to Cart -->
                <div class="space-y-6">
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-900 mb-3">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" class="w-24 text-center border rounded-xl py-2">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                        </div>
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 rounded-xl font-bold text-lg hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl">
                            🛒 Tambah ke Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
