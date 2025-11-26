<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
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
        <a href="#" class="hover:text-blue-600 transition">Home</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="#" class="hover:text-blue-600 transition">Produk</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-900 font-medium">Nama Produk</span>
    </nav>
</div>

<!-- Main Product Section -->
<div class="max-w-7xl mx-auto px-4 pb-12">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            <!-- Image Gallery -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-8 lg:p-12">
                <div class="sticky top-8">
                    <div class="relative group mb-6">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <img src="https://via.placeholder.com/500x400" 
                             alt="Produk" 
                             id="mainImage"
                             class="w-full h-96 object-cover rounded-2xl shadow-xl transform group-hover:scale-105 transition-transform duration-500">
                        
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">HOT</span>
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">-20%</span>
                        </div>

                        <button class="absolute top-4 right-4 bg-white p-3 rounded-full shadow-lg hover:bg-gray-50 transition opacity-0 group-hover:opacity-100">
                            🔍
                        </button>
                    </div>
                    <!-- Thumbnails -->
                    <div class="grid grid-cols-4 gap-3">
                        <button class="border-2 border-blue-500 rounded-lg overflow-hidden hover:border-blue-600 transition">
                            <img src="https://via.placeholder.com/100x80" alt="Thumb 1" class="w-full h-20 object-cover">
                        </button>
                        <button class="border-2 border-gray-200 rounded-lg overflow-hidden hover:border-blue-500 transition">
                            <img src="https://via.placeholder.com/100x80" alt="Thumb 2" class="w-full h-20 object-cover opacity-75">
                        </button>
                        <button class="border-2 border-gray-200 rounded-lg overflow-hidden hover:border-blue-500 transition">
                            <img src="https://via.placeholder.com/100x80" alt="Thumb 3" class="w-full h-20 object-cover opacity-75">
                        </button>
                        <button class="border-2 border-gray-200 rounded-lg overflow-hidden hover:border-blue-500 transition">
                            <img src="https://via.placeholder.com/100x80" alt="Thumb 4" class="w-full h-20 object-cover opacity-75">
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="p-8 lg:p-12">
                <div class="flex items-center justify-between mb-4">
                    <span class="bg-purple-100 text-purple-600 text-xs font-semibold px-3 py-1 rounded-full">Kategori Produk</span>
                    <div class="flex items-center gap-2 text-gray-600">
                        Share: <button class="p-2 hover:bg-gray-100 rounded-full transition">FB</button>
                        <button class="p-2 hover:bg-gray-100 rounded-full transition">IG</button>
                        <button class="p-2 hover:bg-gray-100 rounded-full transition">TW</button>
                    </div>
                </div>

                <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">Nama Produk</h1>

                <div class="flex items-center gap-4 mb-6">
                    <div class="flex items-center gap-1">
                        ⭐⭐⭐⭐☆
                        <span class="text-gray-700 font-semibold">4.8</span>
                    </div>
                    <div class="h-4 w-px bg-gray-300"></div>
                    <span class="text-green-600 text-sm font-medium">✓ Stok Tersedia</span>
                </div>

                <!-- Price -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 mb-6">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="text-4xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Rp 1.200.000
                        </span>
                        <span class="bg-red-500 text-white text-sm font-bold px-3 py-1 rounded-full">HEMAT 20%</span>
                    </div>
                    <p class="text-gray-500 line-through text-lg">Rp 1.500.000</p>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Keunggulan Produk</h3>
                    <ul class="space-y-3">
                        <li>✔ Kualitas premium dengan bahan terbaik</li>
                        <li>✔ Garansi resmi 1 tahun</li>
                        <li>✔ Gratis pengiriman ke seluruh Indonesia</li>
                    </ul>
                </div>

                <!-- Quantity & Add to Cart -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-3">Jumlah</label>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center border-2 border-gray-300 rounded-xl overflow-hidden">
                                <button type="button" onclick="decrementQuantity()" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 transition font-bold text-gray-700">−</button>
                                <input type="number" id="jumlah" min="1" value="1" class="w-20 text-center font-semibold text-lg border-0 focus:outline-none focus:ring-0" readonly>
                                <button type="button" onclick="incrementQuantity()" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 transition font-bold text-gray-700">+</button>
                            </div>
                            <span class="text-gray-600">Stok: <span class="font-semibold text-gray-900">99 pcs</span></span>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg hover:shadow-xl">Tambah ke Keranjang</button>
                        <button class="bg-white border-2 border-red-500 text-red-500 p-4 rounded-xl hover:bg-red-50 transition-all duration-300 shadow-lg hover:shadow-xl">❤️</button>
                    </div>
                    <button class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 rounded-xl font-bold text-lg hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg hover:shadow-xl">Beli Sekarang</button>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-4 mt-8 pt-8 border-t">
                    <div class="text-center">
                        <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">💳</div>
                        <p class="text-xs font-semibold text-gray-700">Pembayaran Aman</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">✅</div>
                        <p class="text-xs font-semibold text-gray-700">Produk Original</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">📦</div>
                        <p class="text-xs font-semibold text-gray-700">Gratis Retur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function incrementQuantity() {
    const input = document.getElementById('jumlah');
    input.value = parseInt(input.value) + 1;
}
function decrementQuantity() {
    const input = document.getElementById('jumlah');
    if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
}
</script>
</body>
</html>
