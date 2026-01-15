@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg" style="border-radius: 20px; background: linear-gradient(135deg, #198754 0%, #28a745 100%);">
                <div class="card-body p-5 text-white">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h1 class="fw-bold mb-3">Selamat Datang, {{ Auth::user()->name }}! 🌿</h1>
                            <p class="lead mb-4">Siap untuk belanja bahan makanan segar hari ini? Kami punya stok terbaru.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg rounded-pill fw-bold text-success px-5 shadow">
                                Mulai Belanja Sekarang
                            </a>
                        </div>
                        <div class="col-md-5 text-center d-none d-md-block">
                            <i class="bi bi-shop text-white" style="font-size: 150px; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 15px;">
                        <h6 class="text-muted fw-bold">PRODUK TERSEDIA</h6>
                        <h2 class="text-success fw-bold">{{ \App\Models\Product::count() }}</h2>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 15px;">
                        <h6 class="text-muted fw-bold">ISI KERANJANG</h6>
                        <h2 class="text-success fw-bold">{{ count(session('cart', [])) }}</h2>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-radius: 15px;">
                        <h6 class="text-muted fw-bold">STATUS BOT</h6>
                        <h2 class="text-primary fw-bold">ONLINE</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection