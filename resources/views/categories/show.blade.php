
@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail Kategori</h3>
        <p class="text-muted mb-0">
            Informasi kategori dan produk terkait.
        </p>
    </div>

    <a href="{{ route('categories.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Informasi Kategori</h5>

        <div class="mb-3">
            <label class="text-muted">Nama Kategori</label>
            <p class="fw-semibold mb-0">{{ $category->name }}</p>
        </div>

        <div class="mb-3">
            <label class="text-muted">Deskripsi</label>
            <p class="mb-0">
                {{ $category->description ?? '-' }}
            </p>
        </div>

        <div>
            <label class="text-muted">Jumlah Produk</label>
            <p class="fw-semibold mb-0">
                {{ $category->products->count() }} produk
            </p>
        </div>

    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Daftar Produk</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($category->products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </td>
                            <td>{{ $product->stock }} {{ $product->unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada produk dalam kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
