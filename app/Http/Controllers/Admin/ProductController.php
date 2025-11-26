<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index()
    {
        $products = Product::with('category')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'kategori_id' => 'nullable|exists:categories,id',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',
        'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $imageName = null;
    if ($request->hasFile('gambar')) {
        $image = $request->file('gambar');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->storeAs('public/products', $imageName);
    }

    Product::create([
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
        'kategori_id' => $request->kategori_id,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'gambar' => $imageName
    ]);

    return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
}

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        
        $product->update([
            'nama' => $validated['name'],
            'deskripsi' => $validated['description'],
            'harga' => $validated['price'],
            'stok' => $validated['stock'],
            'kategori_id' => $validated['category_id'],
        ]);

        return redirect()->route('admin.products.index')
                       ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
                       ->with('success', 'Produk berhasil dihapus');
    }
}
