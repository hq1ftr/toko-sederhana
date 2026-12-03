
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Detail Supplier</h2>
            <p class="text-muted mb-0">Informasi lengkap supplier.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.edit', $supplier) }}"
               class="btn btn-warning">
                Edit Supplier
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            Informasi Supplier
        </div>

        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="25%">Nama Supplier</th>
                    <td>{{ $supplier->name }}</td>
                </tr>

                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $supplier->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $supplier->email ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $supplier->address ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Terdaftar Sejak</th>
                    <td>{{ $supplier->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            Riwayat Pergerakan Stok
        </div>

        <div class="card-body">
            @if ($supplier->stockMovements->isEmpty())
                <div class="alert alert-info mb-0">
                    Belum ada riwayat pergerakan stok untuk supplier ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jenis Pergerakan</th>
                                <th>Jumlah</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($supplier->stockMovements as $movement)
                                <tr>
                                    <td>
                                        {{ $movement->occurred_at->format('d-m-Y H:i') }}
                                    </td>
                                    <td>
                                        {{ $movement->product->name }}
                                    </td>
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
