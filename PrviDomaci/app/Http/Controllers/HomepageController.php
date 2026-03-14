<?php

namespace App\Http\Controllers;

use App\Models\ProductsModel;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $sat = now()->format('H');
        $trenutnoVreme = now()->format('H:i:s');

        $products = ProductsModel::orderByDesc("id")
            ->take(6)
            ->get();

        return view('welcome', compact('trenutnoVreme', 'sat', 'products'));
    }

    public function allProducts()
    {
        $products = ProductsModel::all();

        return view('products', compact('products'));
    }

    public function singleProduct($id)
    {
        $product = ProductsModel::find($id);

        return view('product', compact('product'));
    }

    public function createProduct()
    {
        return view('create-product');
    }

    public function storeProduct(Request $request)
    {
        ProductsModel::create([
            'title' => $request->title,
            'price' => $request->price
        ]);

        return redirect()->route('products.all');
    }

    public function deleteProduct($id)
    {
        $product = ProductsModel::find($id);

        if ($product) {
            $product->delete();
        }

        return redirect()->route('products.all');
    }
}
