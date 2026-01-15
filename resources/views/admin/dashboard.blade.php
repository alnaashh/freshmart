@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Ringkasan Bisnis <span class="text-success">FreshMart</span> 📊</h2>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-3">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Total Produk</h6>
                    <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Total Pelanggan</h6>
                    <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark p-3">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Total Nilai Aset</h6>
                    <h2 class="fw-bold mb-0">Rp {{ number_format($totalPrice, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-3">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold opacity-75">Admin Aktif</h6>
                    <h2 class="fw-bold mb-0">{{ $totalAdmin }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Produk Terbaru yang Masuk</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Tanggal Input</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestProducts as $lp)
                                <tr>
                                    <td>{{ $lp->name }}</td>
                                    <td class="text-success fw-bold">Rp {{ number_format($lp->price, 0, ',', '.') }}</td>
                                    <td class="text-muted small">{{ $lp->created_at->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-light">
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold mb-3">Aksi Cepat</h5>
                    <a href="{{ route('products.create') }}" class="btn btn-success w-100 rounded-pill mb-2 py-2 fw-bold">
                        Tambah Produk Baru
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark w-100 rounded-pill py-2">
                        Lihat Katalog Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection