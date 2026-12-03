
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Data Supplier</h2>
            <p class="text-muted mb-0">
                Kelola informasi pemasok barang toko.
            </p>
        </div>

        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            + Tambah Supplier
        </a>
    </div>

    @if ($suppliers->isEmpty())
        <div class="alert alert-info">
            Belum ada data supplier.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Supplier</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Jumlah Riwayat Stok</th>
                            <th width="210">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                                <td>{{ $supplier->name }}</td>
                                <td>{{ $supplier->phone ?? '-' }}</td>
                                <td>{{ $supplier->email ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $supplier->stock_movements_count }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('suppliers.show', $supplier) }}"
                                       class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
