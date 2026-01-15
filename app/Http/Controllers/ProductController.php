<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // Memanggil model Category agar dropdown & filter dinamis
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk dengan fitur Pencarian dan Filter Kategori Dinamis.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        // SOLUSI ERROR: Ambil semua kategori dari database untuk tombol filter
        $categories = Category::all(); 

        $products = Product::with('category') // Eager loading untuk efisiensi data
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                // Filter berdasarkan ID kategori yang dipilih
                return $query->where('category_id', $categoryId);
            })
            ->latest() 
            ->paginate(8) 
            ->withQueryString();

        // Pastikan 'categories' dikirim ke view index
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock'       => 'required|integer|min:0',
            'img'         => 'required|url',
            'description' => 'nullable|string'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk dan stok berhasil ditambahkan!');
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all(); 
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock'       => 'required|integer|min:0',
            'img'         => 'required|url',
            'description' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Data produk dan stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}