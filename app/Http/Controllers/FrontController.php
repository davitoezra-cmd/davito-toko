<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function home()
    {
        $products = Product::all();
        return view('front.home', compact('products'));
    }

    public function show(Product $product)
    {
        return view('front.show', compact('product'));
    }
}
