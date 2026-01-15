<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "img" => $product->img
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambah ke keranjang!');
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk dihapus!');
        }
    }

    // checkout
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (!$cart) {
            return redirect()->back()->with('error', 'Keranjang Anda masih kosong!');
        }

        $total = 0;
        $pesan = "*PESANAN BARU - FRESHMART*\n";
        $pesan .= "--------------------------\n";
        $pesan .= "Nama Pembeli: " . auth()->user()->name . "\n\n";

        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            $pesan .= "• " . $item['name'] . " (" . $item['quantity'] . "x)\n";
            $pesan .= "  Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        }

        $pesan .= "--------------------------\n";
        $pesan .= "*TOTAL PEMBAYARAN: Rp " . number_format($total, 0, ',', '.') . "*\n\n";
        $pesan .= "Mohon segera diproses, terima kasih!";

        $nomorWa = "6285814464101";

        session()->forget('cart');

        return redirect("https://wa.me/$nomorWa?text=" . urlencode($pesan));
    }
}