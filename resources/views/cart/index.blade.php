@extends('layouts.app')

@section('content')
<style>
    .cart-card {
        border-radius: 20px;
        border: none;
    }
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        border-top: none;
        color: #6c757d;
        padding: 15px;
    }
    .product-img-cart {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 12px;
    }
    .btn-remove {
        width: 35px;
        height: 35px;
        padding: 0;
        line-height: 35px;
        border-radius: 50%;
        transition: 0.3s;
    }
    .btn-remove:hover {
        background-color: #dc3545;
        color: white;
    }
    .summary-box {
        background-color: #f8f9fa;
        border-radius: 15px;
        padding: 25px;
    }
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="fw-bold mb-4 text-dark">Keranjang Belanja <span class="text-success">Anda</span> 🛒</h2>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert" style="border-radius: 10px;">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="card cart-card shadow-sm mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart as $id => $details)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $details['img'] }}" class="product-img-cart shadow-sm me-3" alt="{{ $details['name'] }}">
                                                    <div>
                                                        <h6 class="fw-bold mb-0 text-dark">{{ $details['name'] }}</h6>
                                                        <small class="text-muted">Produk Segar</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-muted">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border px-3 py-2 fw-normal" style="font-size: 0.9rem;">
                                                    {{ $details['quantity'] }} pcs
                                                </span>
                                            </td>
                                            <td class="fw-bold text-success">
                                                Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('cart.remove') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $id }}">
                                                    <button type="submit" class="btn btn-outline-danger btn-remove shadow-sm" title="Hapus Item">
                                                        ✕
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="summary-box shadow-sm">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Total Barang</span>
                                <span class="fw-bold text-dark">{{ count($cart) }} Item</span>
                            </div>
                            <hr class="opacity-25">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0 text-dark">Total Tagihan</h5>
                                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                            </div>
                            
                            <div class="d-grid gap-3">
                                <form action="{{ route('cart.checkout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">
                                        Checkout via WhatsApp 📱
                                    </button>
                                </form>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm border-0 fw-bold">
                                    ← Lanjut Belanja
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="card cart-card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <div class="mb-4" style="font-size: 4rem;">🛒</div>
                        <h4 class="fw-bold text-dark">Keranjangmu masih kosong</h4>
                        <p class="text-muted mb-4">Sepertinya Anda belum memilih produk apa pun untuk dibeli.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-success px-5 py-3 rounded-pill fw-bold shadow">
                            Mulai Belanja Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection