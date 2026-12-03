
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Riwayat Pergerakan Stok</h2>

        <div>
            <a href="{{ route('stock-movements.create-in') }}"
                class="btn btn-success">
                + Stock In
            </a>

            <a href="{{ route('stock-movements.create-out') }}"
                class="btn btn-danger">
                - Stock Out
            </a>
        </div>
    </div>

    <div class="card">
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
                            <th>Supplier</th>
                            <th>Pengguna</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($movements as $movement)
                            <tr>
                                <td>{{ $movements->firstItem() + $loop->index }}</td>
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
                                <td>{{ $movement->supplier?->name ?? '-' }}</td>
                                <td>{{ $movement->user->name }}</td>
                                <td>{{ $movement->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada riwayat pergerakan stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $movements->links() }}
        </div>
    </div>
</div>
@endsection
