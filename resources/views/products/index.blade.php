@extends('layouts.app')

@section('content')
<style>
    .product-card { border-radius: 15px; transition: all 0.3s ease; border: none; }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important; }
    .product-link { text-decoration: none; color: #212529; transition: 0.2s; }
    .product-link:hover { color: #198754; }
    .img-wrapper { height: 200px; overflow: hidden; background-color: #f8f9fa; cursor: pointer; }
</style>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-dark m-0">Katalog FreshMart <span class="text-success">Segar</span> 🍎</h2>
            <p class="text-muted">Pilih kebutuhan harian terbaik untuk keluarga Anda.</p>
        </div>
        
        @if(Auth::check() && Auth::user()->is_admin)
        <div class="col-md-5 text-md-end">
            <a href="{{ route('products.create') }}" class="btn btn-outline-success px-4 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-plus-circle-fill"></i> + Tambah Produk Baru
            </a>
        </div>
        @endif
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <div class="input-group">
                    <input type="text" name="search" class="form-control rounded-start-pill ps-4 shadow-sm" 
                           placeholder="Cari buah, sayur, atau susu..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-success rounded-end-pill px-4 shadow-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <a href="{{ route('products.index') }}" 
           class="btn {{ !request('category_id') ? 'btn-success' : 'btn-outline-success' }} rounded-pill px-4 fw-bold">
           Semua
        </a>
        
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" 
           class="btn {{ request('category_id') == $cat->id ? 'btn-success' : 'btn-outline-success' }} rounded-pill px-4 fw-bold">
           {{ $cat->name }}
        </a>
        @endforeach
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert" style="border-radius: 10px;">
            <i class="bi bi-check-circle-fill me-2"></i> <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @forelse($products as $p)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card shadow-sm h-100 overflow-hidden">
                <a href="{{ route('products.show', $p->id) }}">
                    <div class="position-relative img-wrapper">
                        <img src="{{ $p->img }}" class="card-img-top w-100 h-100" style="object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Produk';">
                        <span class="position-absolute top-0 end-0 bg-success text-white px-3 py-1 m-2 rounded-pill fw-bold small shadow-sm">
                            {{ $p->category->name ?? 'Lainnya' }}
                        </span>
                    </div>
                </a>
                
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title fw-bold mb-1 text-truncate">
                        <a href="{{ route('products.show', $p->id) }}" class="product-link">{{ $p->name }}</a>
                    </h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="text-success fw-bold m-0" style="font-size: 1.1rem;">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                        </p>
                        <span class="badge {{ $p->stock <= 5 ? 'bg-danger' : 'bg-light text-muted' }} rounded-pill px-2">
                            Stok: {{ $p->stock }}
                        </span>
                    </div>
                    
                    <div class="mt-auto">
                        <form action="{{ route('cart.add', $p->id) }}" method="POST" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-bold shadow-sm {{ $p->stock == 0 ? 'disabled' : '' }}">
                                <i class="bi bi-cart-plus"></i> {{ $p->stock == 0 ? 'Habis' : 'Tambah Ke Keranjang' }}
                            </button>
                        </form>

                        @if(Auth::check() && Auth::user()->is_admin)
                        <hr class="text-muted opacity-25">
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-light text-warning btn-sm border flex-fill fw-bold rounded-3">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light text-danger btn-sm border w-100 fw-bold rounded-3">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center py-5"><h4>Produk tidak ditemukan.</h4></div>
        @endforelse
    </div>
</div>
@endsection