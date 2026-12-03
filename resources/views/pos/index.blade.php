
@extends('layouts.app')

@section('title', 'Kasir POS')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kasir (Point of Sale)</h3>
            <p class="text-muted mb-0">Pilih produk dan buat transaksi penjualan.</p>
        </div>

        <a href="{{ route('sales.index') }}" class="btn btn-outline-primary">
            Riwayat Penjualan
        </a>
    </div>

    <div class="row g-4">
        {{-- Daftar produk --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Daftar Produk</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        @forelse ($products as $product)
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="fw-bold">
                                            {{ $product->name }}
                                        </h6>

                                        <small class="text-muted">
                                            {{ $product->sku }}
                                        </small>

                                        <p class="mb-1 mt-2">
                                            Kategori:
                                            {{ $product->category->name }}
                                        </p>

                                        <p class="mb-1">
                                            Stok:
                                            <span class="badge bg-success">
                                                {{ $product->stock }}
                                            </span>
                                        </p>

                                        <p class="fw-bold text-primary mb-3">
                                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                        </p>

                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm w-100"
                                            onclick="addToCart(
                                                {{ $product->id }},
                                                @js($product->name),
                                                {{ $product->selling_price }},
                                                {{ $product->stock }}
                                            )">
                                            Tambah ke Keranjang
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">
                                    Belum ada produk dengan stok tersedia.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Keranjang dan pembayaran --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Keranjang Belanja</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('pos.checkout') }}" method="POST" id="checkoutForm">
                        @csrf

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">
                                Nama Pelanggan (Opsional)
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                id="customer_name"
                                class="form-control"
                                value="{{ old('customer_name') }}"
                                placeholder="Masukkan nama pelanggan">
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody id="cartBody">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Keranjang masih kosong.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div id="cartInputs"></div>
                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total Belanja</strong>
                            <strong class="text-primary" id="cartTotal">
                                Rp 0
                            </strong>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">
                                Metode Pembayaran
                            </label>

                            <select
                                name="payment_method"
                                id="payment_method"
                                class="form-select"
                                required>
                                <option value="cash">Tunai</option>
                                <option value="non_cash">Non-Tunai (Transfer / QRIS)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="paid_amount" class="form-label">
                                Nominal Pembayaran
                            </label>

                            <input
                                type="number"
                                name="paid_amount"
                                id="paid_amount"
                                class="form-control"
                                min="0"
                                step="0.01"
                                required>
                        </div>

                        <div class="mb-3" id="referenceContainer" style="display: none;">
                            <label for="payment_reference" class="form-label">
                                Referensi Pembayaran (Opsional)
                            </label>

                            <input
                                type="text"
                                name="payment_reference"
                                id="payment_reference"
                                class="form-control"
                                placeholder="Nomor referensi transfer / QRIS">
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Kembalian</span>
                            <strong id="changeAmount">Rp 0</strong>
                        </div>

                        <div id="paymentMessage" class="small mb-3"></div>

                        <button
                            type="submit"
                            id="checkoutButton"
                            class="btn btn-success w-100"
                            disabled>
                            Proses Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Data keranjang belanja.
    let cart = {};

    // Format angka menjadi Rupiah.
    function formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    }

    // Menambahkan produk ke keranjang.
    function addToCart(id, name, price, stock) {
        if (cart[id]) {
            if (cart[id].quantity >= stock) {
                alert('Jumlah melebihi stok yang tersedia.');
                return;
            }

            cart[id].quantity++;
        } else {
            cart[id] = {
                id: id,
                name: name,
                price: Number(price),
                stock: stock,
                quantity: 1
            };
        }

        renderCart();
    }

    // Mengubah jumlah produk.
    function updateQuantity(id, quantity) {
        quantity = Number(quantity);

        if (!cart[id]) return;

        if (!Number.isInteger(quantity) || quantity < 1) {
            removeFromCart(id);
            return;
        }

        if (quantity > cart[id].stock) {
            alert('Jumlah melebihi stok yang tersedia.');
            quantity = cart[id].stock;
        }

        cart[id].quantity = quantity;
        renderCart();
    }

    // Menghapus produk dari keranjang.
    function removeFromCart(id) {
        delete cart[id];
        renderCart();
    }

    // Menghitung total belanja.
    function calculateTotal() {
        return Object.values(cart).reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
    }

    // Menampilkan keranjang belanja.
    function renderCart() {
        const cartBody = document.getElementById('cartBody');
        const cartInputs = document.getElementById('cartInputs');
        const total = calculateTotal();

        cartBody.innerHTML = '';
        cartInputs.innerHTML = '';

        if (Object.keys(cart).length === 0) {
            cartBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Keranjang masih kosong.
                    </td>
                </tr>
            `;
        }

        Object.values(cart).forEach((item, index) => {
            const subtotal = item.price * item.quantity;

            const row = document.createElement('tr');

            const productCell = document.createElement('td');
            const productName = document.createElement('div');
            productName.textContent = item.name;

            const productPrice = document.createElement('small');
            productPrice.className = 'text-muted';
            productPrice.textContent = formatRupiah(item.price);

            productCell.append(productName, productPrice);

            const quantityCell = document.createElement('td');
            const quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.min = '1';
            quantityInput.max = String(item.stock);
            quantityInput.value = String(item.quantity);
            quantityInput.className = 'form-control form-control-sm';
            quantityInput.style.width = '75px';
            quantityInput.addEventListener('change', function () {
                updateQuantity(item.id, this.value);
            });
            quantityCell.appendChild(quantityInput);

            const subtotalCell = document.createElement('td');
            subtotalCell.textContent = formatRupiah(subtotal);

            const actionCell = document.createElement('td');
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-danger btn-sm';
            removeButton.textContent = 'X';
            removeButton.addEventListener('click', function () {
                removeFromCart(item.id);
            });
            actionCell.appendChild(removeButton);

            row.append(
                productCell,
                quantityCell,
                subtotalCell,
                actionCell
            );

            cartBody.appendChild(row);

            // Input tersembunyi untuk dikirim ke Laravel.
            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = `items[${index}][product_id]`;
            productInput.value = item.id;

            const quantityHidden = document.createElement('input');
            quantityHidden.type = 'hidden';
            quantityHidden.name = `items[${index}][quantity]`;
            quantityHidden.value = item.quantity;

            cartInputs.appendChild(productInput);
            cartInputs.appendChild(quantityHidden);
        });

        document.getElementById('cartTotal').textContent =
            formatRupiah(total);

        updatePayment();
    }

    // Mengatur pembayaran dan kembalian.
    function updatePayment() {
        const total = calculateTotal();

        const paymentMethod =
            document.getElementById('payment_method').value;

        const paidAmount = Number(
            document.getElementById('paid_amount').value
        ) || 0;

        const changeAmount = Math.max(0, paidAmount - total);

        const changeElement =
            document.getElementById('changeAmount');

        const messageElement =
            document.getElementById('paymentMessage');

        const checkoutButton =
            document.getElementById('checkoutButton');

        const referenceContainer =
            document.getElementById('referenceContainer');

        referenceContainer.style.display =
            paymentMethod === 'non_cash' ? 'block' : 'none';

        changeElement.textContent = formatRupiah(
            paymentMethod === 'cash' ? changeAmount : 0
        );

        let validPayment = false;

        if (total > 0) {
            if (paymentMethod === 'cash') {
                validPayment = paidAmount >= total;

                messageElement.textContent = validPayment
                    ? 'Pembayaran mencukupi.'
                    : 'Nominal pembayaran masih kurang.';

            } else {
                validPayment = paidAmount === total;

                messageElement.textContent = validPayment
                    ? 'Nominal pembayaran sesuai.'
                    : 'Pembayaran non-tunai harus sama dengan total belanja.';
            }
        } else {
            messageElement.textContent = 'Tambahkan produk terlebih dahulu.';
        }

        messageElement.className = validPayment
            ? 'small mb-3 text-success'
            : 'small mb-3 text-danger';

        checkoutButton.disabled = !validPayment;
    }

    // Perbarui pembayaran ketika input berubah.
    document.getElementById('paid_amount')
        .addEventListener('input', updatePayment);

    document.getElementById('payment_method')
        .addEventListener('change', updatePayment);

    // Cegah checkout jika keranjang kosong.
    document.getElementById('checkoutForm')
        .addEventListener('submit', function (event) {
            if (Object.keys(cart).length === 0) {
                event.preventDefault();
                alert('Keranjang belanja masih kosong.');
            }
        });

    renderCart();
</script>
@endsection
