<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalAdmin = User::where('is_admin', 1)->count();
        
        // Perhitungan Aset Baru: Menghitung total (Harga * Stok) untuk semua produk
        $totalPrice = Product::selectRaw('SUM(price * stock) as total')->first()->total;
        
        // Mengambil produk yang stoknya 5 atau kurang untuk peringatan
        $lowStockProducts = Product::where('stock', '<=', 5)->get();
        
        $latestProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalUsers', 'totalAdmin', 'totalPrice', 'latestProducts', 'lowStockProducts'
        ));
    }
}