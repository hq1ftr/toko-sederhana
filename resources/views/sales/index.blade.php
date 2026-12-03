
@extends('layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Riwayat Penjualan</h3>
        <p class="text-muted mb-0">Daftar transaksi penjualan toko.</p>
    </div>

    <a href="{{ route('pos.index') }}" class="btn btn-primary">
        + Transaksi Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th>Jumlah Jenis</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>
                                {{ $sales->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $sale->invoice_number }}
                            </td>

                            <td>
                                {{ $sale->customer_name ?? 'Umum' }}
                            </td>

                            <td>
                                {{ $sale->user->name }}
                            </td>

                            <td>
                                {{ $sale->items_count }} produk
                            </td>

                            <td>
                                @if ($sale->payment_method === 'cash')
                                    <span class="badge bg-success">
                                        Tunai
                                    </span>
                                @else
                                    <span class="badge bg-primary">
                                        Non-Tunai
                                    </span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $sale->sold_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('sales.show', $sale) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $sales->links() }}
        </div>
    </div>
</div>
@endsection
