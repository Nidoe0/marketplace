<?php
namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $sellers = Seller::with('user')->get();

        return view('vendor.products.create', compact('categories', 'sellers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'seller_id' => 'required|exists:sellers,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        Product::create($request->only(['name', 'category_id', 'seller_id', 'price', 'stock', 'description']));

        return redirect()->route('vendor.products.index')->with('success', 'Produit ajouté avec succès.');
    }
}
