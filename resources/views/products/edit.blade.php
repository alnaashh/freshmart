@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white fw-bold py-3 text-dark">
                    <i class="bi bi-pencil-square me-2"></i> Edit Produk: {{ $product->name }}
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="name" class="form-control rounded-3" value="{{ $product->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-box-seam"></i></span>
                                <input type="number" name="stock" class="form-control rounded-end-3" value="{{ $product->stock }}" placeholder="Contoh: 10" required min="0">
                            </div>
                            <small class="text-muted">Stok saat ini menentukan "Total Nilai Aset" di Dashboard.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" value="{{ $product->price }}" required min="0">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Produk</label>
                            <textarea name="description" class="form-control rounded-3" rows="4">{{ $product->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">URL Gambar</label>
                            <input type="text" name="img" class="form-control rounded-3" value="{{ $product->img }}" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning py-2 rounded-pill fw-bold shadow-sm text-white">
                                <i class="bi bi-save2-fill"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-light py-2 rounded-pill fw-bold border">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection