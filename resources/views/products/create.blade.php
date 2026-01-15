@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white fw-bold py-3">Tambah Produk Baru</div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Apel Malang" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                <option value="" disabled selected>Pilih Kategori...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Pilihan ini muncul otomatis dari tabel Categories.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Stok</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                                <input type="number" name="stock" class="form-control rounded-end-3" placeholder="Masukkan jumlah stok awal" required min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" placeholder="Contoh: 25000" required min="0">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Produk</label>
                            <textarea name="description" class="form-control rounded-3" rows="4" placeholder="Ceritakan manfaat atau keunggulan produk ini..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">URL Gambar</label>
                            <input type="text" name="img" class="form-control rounded-3" placeholder="Masukkan URL gambar" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-plus-circle"></i> Simpan Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection