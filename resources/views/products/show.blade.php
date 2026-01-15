@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="text-success text-decoration-none fw-bold">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="{{ $product->img }}" 
                     class="img-fluid" 
                     alt="{{ $product->name }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Produk+Segar';">
            </div>
        </div>

        <div class="col-md-6">
            <div class="ps-md-4">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-2">Produk Pilihan</span>
                <h1 class="fw-bold text-dark display-5 mb-3">{{ $product->name }}</h1>
                
                <h3 class="text-success fw-bold mb-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h3>

                <div class="mb-4">
                    <h5 class="fw-bold">Deskripsi Produk</h5>
                    <p class="text-muted lh-lg">
                        {{-- Mengambil data asli dari database --}}
                        {{ $product->description ?? 'Nikmati kesegaran ' . $product->name . ' kualitas terbaik dari FreshMart. Dipilih langsung dari petani lokal.' }}
                    </p>
                </div>

                <div class="d-grid gap-2 d-md-flex mt-5">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow">
                            🛒 Tambah ke Keranjang
                        </button>
                    </form>
                    
                    @if(Auth::check() && Auth::user()->is_admin)
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-warning btn-lg rounded-pill px-4 py-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection