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
        @guest
            <a href="{{ route('login') }}" 
               class="absolute top-4 right-4 px-6 py-2 bg-white text-blue-600 font-semibold rounded-full shadow-lg hover:bg-gray-100 transition">
               Login
            </a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST" class="absolute top-4 right-4">
                @csrf
                <button type="submit" 
                        class="px-6 py-2 bg-white text-blue-600 font-semibold rounded-full shadow-lg hover:bg-gray-100 transition">
                    Logout
                </button>
            </form>
        @endauth

        <h1 class="text-5xl font-bold mb-4 animate-fade-in">Koleksi Produk Terbaik</h1>
        <p class="text-xl text-blue-100 mb-8">Temukan produk pilihan dengan harga terbaik</p>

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

    <!-- Products Grid -->
    <div class="max-w-7xl mx-auto px-4 mb-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative overflow-hidden bg-gray-100">
                    <img src="{{ $product->gambar ? asset('storage/' . $product->gambar) : asset('images/no-image.png') }}" 
                    alt="{{ $product->nama }}" 
                    class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">

                </div>
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">{{ $product->nama }}</h2>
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

                        <!-- Form Tambah ke Keranjang -->
                        <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $product->id }}">
                            <input type="hidden" name="jumlah" value="1">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white p-3 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                🛒 Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-gray-500">Belum ada produk tersedia.</p>
            @endforelse
        </div>
    </div>

</body>
</html>
