
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4">
                {{ $type === 'in' ? 'Form Stock In' : 'Form Stock Out' }}
            </h2>

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('stock-movements.store') }}"
                        method="POST">
                        @csrf

                        <input type="hidden" name="type" value="{{ $type }}">

                        <div class="mb-3">
                            <label class="form-label">Produk</label>

                            <select name="product_id"
                                class="form-select @error('product_id') is-invalid @enderror">

                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                        (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>

                            @error('product_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if ($type === 'in')
                            <div class="mb-3">
                                <label class="form-label">Supplier</label>

                                <select name="supplier_id"
                                    class="form-select @error('supplier_id') is-invalid @enderror">

                                    <option value="">-- Pilih Supplier --</option>

                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('supplier_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>

                            <input type="number"
                                name="quantity"
                                min="1"
                                value="{{ old('quantity') }}"
                                class="form-control @error('quantity') is-invalid @enderror">

                            @error('quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Transaksi</label>

                            <input type="datetime-local"
                                name="occurred_at"
                                value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}"
                                class="form-control @error('occurred_at') is-invalid @enderror">

                            @error('occurred_at')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>

                            <textarea name="notes"
                                class="form-control"
                                rows="3">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('stock-movements.index') }}"
                                class="btn btn-secondary">
                                Kembali
                            </a>

                            <button type="submit"
                                class="btn {{ $type === 'in' ? 'btn-success' : 'btn-danger' }}">
                                Simpan Transaksi
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
