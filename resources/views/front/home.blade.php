<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Produk Terbaik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.6s ease-out; }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 text-white py-16 px-4 mb-12 rounded-3xl shadow-2xl text-center relative">
        
        <!-- Tombol Login di kanan atas -->
        <a href="{{ route('login') }}" 
           class="absolute top-4 right-4 px-6 py-2 bg-white text-blue-600 font-semibold rounded-full shadow-lg hover:bg-gray-100 transition">
           Login
        </a>

        <h1 class="text-5xl font-bold mb-4 animate-fade-in">Koleksi Produk Terbaik</h1>
        <p class="text-xl text-blue-100 mb-8">Temukan produk pilihan dengan harga terbaik</p>

        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto">
            <div class="relative">
                <input type="text" placeholder="Cari produk yang Anda inginkan..." 
                       class="w-full px-6 py-4 rounded-full text-gray-800 shadow-lg focus:outline-none focus:ring-4 focus:ring-white/50 transition">
                <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-blue-500 to-purple-500 text-white px-8 py-2 rounded-full hover:from-blue-600 hover:to-purple-600 transition">
                    Cari
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="max-w-7xl mx-auto mb-8 px-4">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-lg">
            <div class="flex items-center gap-4 flex-wrap">
                <span class="text-gray-700 font-semibold">Filter:</span>
                <button class="px-6 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full hover:shadow-lg transition transform hover:scale-105">Semua</button>
                <button class="px-6 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition">Terpopuler</button>
                <button class="px-6 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition">Terbaru</button>
                <button class="px-6 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition">Termurah</button>
            </div>

            <div class="flex items-center gap-2">
                <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Urutkan</option>
                    <option>Harga Terendah</option>
                    <option>Harga Tertinggi</option>
                    <option>Nama A-Z</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="max-w-7xl mx-auto px-4 mb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            @forelse($products as $product)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative overflow-hidden bg-gray-100">
                   <img src="{{ asset('uploads/products/' . $product->gambar) }}" alt="">

                         alt="{{ $product->nama }}" 
                         class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_new)
                        <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">NEW</span>
                        @endif
                    </div>
                    <div class="absolute top-4 right-4 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <button class="bg-white p-2 rounded-full shadow-lg hover:bg-red-50 transition">❤</button>
                        <button class="bg-white p-2 rounded-full shadow-lg hover:bg-blue-50 transition">👁️</button>
                    </div>
                </div>
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">{{ $product->nama }}</h2>
                    <div class="flex items-center gap-1 mb-3">
                        <div class="flex text-yellow-400">
                            ★★★★☆
                        </div>
                        <span class="text-xs text-gray-600">(4.0)</span>
                    </div>
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-2xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Rp {{ number_format($product->harga,0,',','.') }}
                        </p>
                        @if($product->diskon)
                        <span class="bg-green-100 text-green-600 text-xs font-semibold px-3 py-1 rounded-full">-{{ $product->diskon }}%</span>
                        @endif
                    </div>
                    <div class="mt-6 flex gap-2">
                        <a href="{{ route('products.show', $product->id) }}" 
                           class="flex-1 text-center bg-gradient-to-r from-blue-500 to-blue-600 text-white py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            Lihat Detail
                        </a>
                        <button class="bg-gradient-to-r from-green-500 to-green-600 text-white p-3 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            🛒
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-gray-500">Belum ada produk tersedia.</p>
            @endforelse
            
        </div>
    </div>

    <!-- Newsletter Section -->
    <div class="max-w-7xl mx-auto px-4 mb-12">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl p-12 text-center text-white shadow-2xl">
            <h2 class="text-3xl font-bold mb-4">Dapatkan Penawaran Spesial!</h2>
            <p class="text-lg mb-6 text-purple-100">Berlangganan newsletter kami dan dapatkan diskon hingga 50%</p>
            <div class="max-w-md mx-auto flex gap-2">
                <input type="email" placeholder="Masukkan email Anda" 
                       class="flex-1 px-6 py-3 rounded-full text-gray-800 focus:outline-none focus:ring-4 focus:ring-white/50">
                <button class="bg-white text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                    Subscribe
                </button>
            </div>
        </div>
    </div>

</body>
</html>
