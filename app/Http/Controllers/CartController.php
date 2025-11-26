<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Tampilkan keranjang
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $carts = $user->carts()->with('product')->get();
        $total = $carts->sum(function($cart) {
            return $cart->product->harga * $cart->jumlah;
        });

        return view('front.cart', compact('carts', 'total'));
    }

    // Tambah ke keranjang
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())
                    ->where('produk_id', $validated['produk_id'])
                    ->first();

        if ($cart) {
            $cart->increment('jumlah', $validated['jumlah']);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'produk_id' => $validated['produk_id'],
                'jumlah' => $validated['jumlah'],
            ]);
        }

       return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    // Update jumlah produk
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart->update([
            'jumlah' => $validated['jumlah']
        ]);

        return back()->with('success', 'Jumlah produk diupdate');
    }

    // Hapus produk dari keranjang
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang');
    }
}
