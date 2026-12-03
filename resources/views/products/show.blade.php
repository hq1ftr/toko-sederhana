
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Detail Produk</h2>
            <p class="text-muted mb-0">Informasi lengkap produk.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                Edit Produk
            </a>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            Informasi Produk
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">SKU</th>
                            <td>{{ $product->sku }}</td>
                        </tr>
                        <tr>
                            <th>Nama Produk</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $product->category->name }}</td>
                        </tr>
                        <tr>
                            <th>Satuan</th>
                            <td>{{ $product->unit }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $product->description ?? '-' }}</td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Harga Beli</th>
                            <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Stok Saat Ini</th>
                            <td>
                                @if ($product->stock <= $product->min_stock)
                                    <span class="badge bg-danger">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Stok Minimum</th>
                            <td>{{ $product->min_stock }} {{ $product->unit }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $product->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            Riwayat Pergerakan Stok
        </div>

        <div class="card-body">
            @if ($product->stockMovements->isEmpty())
                <div class="alert alert-info mb-0">
                    Belum ada riwayat pergerakan stok untuk produk ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($product->stockMovements as $movement)
                                <tr>
                                    <td>{{ $movement->occurred_at->format('d-m-Y H:i') }}</td>
                                    <td>{{ $movement->type }}</td>
                                    <td>{{ $movement->quantity }}</td>
                                    <td>{{ $movement->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
