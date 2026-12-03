@extends('layouts.app')

@section('content')
<div class="container">

    {{-- Judul Dashboard --}}
    <div class="mb-4">
        <h2>Dashboard Inventaris</h2>
        <p class="text-muted">
            Ringkasan kondisi inventaris dan penjualan Toko Sederhana.
        </p>
    </div>

    {{-- Ringkasan Data Inventaris --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Produk</h6>
                    <h2 class="text-primary">{{ $totalProducts }}</h2>
                    <small>Produk terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Kategori</h6>
                    <h2 class="text-success">{{ $totalCategories }}</h2>
                    <small>Kategori produk</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Supplier</h6>
                    <h2 class="text-info">{{ $totalSuppliers }}</h2>
                    <small>Supplier terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Stok</h6>
                    <h2 class="text-warning">{{ number_format($totalStock, 0, ',', '.') }}</h2>
                    <small>Total seluruh unit stok</small>
                </div>
            </div>
        </div>

        {{-- Statistik Stok Masuk --}}
        <div class="col-md-6">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Stok Masuk</h6>
                    <h2 class="text-success">
                        +{{ number_format($totalStockIn, 0, ',', '.') }}
                    </h2>
                    <small>Total unit barang yang masuk</small>
                </div>
            </div>
        </div>

        {{-- Statistik Stok Keluar --}}
        <div class="col-md-6">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Stok Keluar</h6>
                    <h2 class="text-danger">
                        -{{ number_format($totalStockOut, 0, ',', '.') }}
                    </h2>
                    <small>Total unit barang yang keluar</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Ringkasan Penjualan --}}
    <div class="mb-3">
        <h4>Ringkasan Penjualan</h4>
        <p class="text-muted">
            Informasi pendapatan dan aktivitas transaksi penjualan.
        </p>
    </div>

    <div class="row g-3 mb-4">

        {{-- Pendapatan Hari Ini --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <h6 class="text-muted">Pendapatan Hari Ini</h6>
                    <h3 class="text-success">
                        Rp{{ number_format($todayRevenue, 0, ',', '.') }}
                    </h3>
                    <small>Total nilai penjualan hari ini</small>
                </div>
            </div>
        </div>

        {{-- Pendapatan Bulan Ini --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <h6 class="text-muted">Pendapatan Bulan Ini</h6>
                    <h3 class="text-primary">
                        Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}
                    </h3>
                    <small>Total nilai penjualan bulan ini</small>
                </div>
            </div>
        </div>

        {{-- Jumlah Transaksi Hari Ini --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-info h-100">
                <div class="card-body">
                    <h6 class="text-muted">Transaksi Hari Ini</h6>
                    <h3 class="text-info">
                        {{ number_format($todayTransactionCount, 0, ',', '.') }}
                    </h3>
                    <small>Jumlah transaksi penjualan hari ini</small>
                </div>
            </div>
        </div>

        {{-- Rata-rata Transaksi --}}
        <div class="col-md-6 col-xl-3">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <h6 class="text-muted">Rata-rata Transaksi</h6>
                    <h3 class="text-warning">
                        Rp{{ number_format($averageTransaction, 0, ',', '.') }}
                    </h3>
                    <small>Rata-rata nilai transaksi hari ini</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Produk dengan Stok Menipis --}}
    <div class="card mb-4">
        <div class="card-header bg-warning-subtle">
            <h5 class="mb-0">Produk dengan Stok Menipis</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>{{ $product->min_stock }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        Stok Menipis
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada produk dengan stok menipis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Transaksi Stok Terbaru --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">5 Transaksi Stok Terbaru</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah</th>
                            <th>Pengguna</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentMovements as $movement)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $movement->occurred_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $movement->product->name }}</td>
                                <td>
                                    @if ($movement->type === 'in')
                                        <span class="badge bg-success">
                                            Stock In
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Stock Out
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $movement->quantity }}</td>
                                <td>{{ $movement->user->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada transaksi stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('stock-movements.index') }}"
                class="btn btn-primary btn-sm">
                Lihat Semua Riwayat Transaksi Stok
            </a>
        </div>
    </div>

    {{-- Tombol Riwayat Penjualan --}}
    <div class="mb-4">
        <a href="{{ route('sales.index') }}" class="btn btn-success">
            Lihat Riwayat Penjualan
        </a>
    </div>

</div>
@endsection