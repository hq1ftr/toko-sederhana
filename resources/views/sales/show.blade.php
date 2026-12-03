
@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail Penjualan</h3>
        <p class="text-muted mb-0">
            Invoice: {{ $sale->invoice_number }}
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-primary">
            Cetak Struk
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm" id="receipt">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold">TOKO SEDERHANA</h4>
            <p class="text-muted mb-0">Struk Penjualan</p>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-sm-6">
                <p class="mb-1">
                    <strong>Nomor Invoice:</strong>
                    {{ $sale->invoice_number }}
                </p>

                <p class="mb-1">
                    <strong>Tanggal:</strong>
                    {{ $sale->sold_at->format('d/m/Y H:i:s') }}
                </p>
            </div>

            <div class="col-sm-6">
                <p class="mb-1">
                    <strong>Kasir:</strong>
                    {{ $sale->user->name }}
                </p>

                <p class="mb-1">
                    <strong>Pelanggan:</strong>
                    {{ $sale->customer_name ?? 'Umum' }}
                </p>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>SKU</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->sku }}</td>
                            <td>
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong>
                        Rp {{ number_format($sale->subtotal, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Total</span>
                    <strong>
                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Metode Pembayaran</span>
                    <strong>
                        {{ $sale->payment_method === 'cash' ? 'Tunai' : 'Non-Tunai' }}
                    </strong>
                </div>

                @if ($sale->payment_reference)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Referensi</span>
                        <strong>{{ $sale->payment_reference }}</strong>
                    </div>
                @endif

                <div class="d-flex justify-content-between mb-2">
                    <span>Jumlah Dibayar</span>
                    <strong>
                        Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Kembalian</span>
                    <strong>
                        Rp {{ number_format($sale->change_amount, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>

        <hr>

        <div class="text-center mt-4">
            <p class="fw-semibold mb-1">Terima kasih telah berbelanja!</p>
            <small class="text-muted">Simpan struk ini sebagai bukti transaksi.</small>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #receipt, #receipt * {
            visibility: visible;
        }

        #receipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
        }

        .card {
            border: none !important;
        }
    }
</style>
@endsection
