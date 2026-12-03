<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * Menampilkan halaman kasir dan daftar produk.
     */
    public function index()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products'));
    }

    /**
     * Memproses checkout dan menyimpan transaksi penjualan.
     */
    public function checkout(Request $request)
    {
        // Validasi data yang dikirim dari halaman kasir.
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],

            'payment_method' => [
                'required',
                'in:cash,non_cash',
            ],

            'paid_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Seluruh proses harus berhasil sebagai satu kesatuan.
        $sale = DB::transaction(function () use ($validated) {

            // Ambil ID produk dari keranjang.
            $productIds = collect($validated['items'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            // Kunci baris produk agar stok tidak diubah bersamaan
            // oleh transaksi lain sebelum checkout selesai.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Pastikan seluruh produk masih tersedia.
            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada produk yang tidak ditemukan.',
                ]);
            }

            $totalCents = 0;
            $saleItems = [];

            // Hitung harga berdasarkan database.
            foreach ($validated['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];

                $product = $products->get($productId);

                // Periksa ketersediaan stok.
                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                // Konversi harga ke satuan sen untuk
                // menghindari perhitungan uang menggunakan float.
                $unitPriceCents = (int) round(
                    (float) $product->selling_price * 100
                );

                $itemSubtotalCents = $unitPriceCents * $quantity;

                $totalCents += $itemSubtotalCents;

                $saleItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPriceCents,
                    'subtotal' => $itemSubtotalCents,
                ];
            }

            // Konversi nominal pembayaran ke satuan sen.
            $paidCents = (int) round(
                (float) $validated['paid_amount'] * 100
            );

            // Validasi pembayaran.
            if ($validated['payment_method'] === 'cash') {
                if ($paidCents < $totalCents) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Pembayaran tunai kurang dari total belanja.',
                    ]);
                }
            } else {
                if ($paidCents !== $totalCents) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Pembayaran non-tunai harus sama dengan total belanja.',
                    ]);
                }
            }

            // Buat nomor invoice unik.
            $invoiceNumber = 'INV-' .
                now()->format('YmdHis') . '-' .
                strtoupper(Str::random(6));

            // Simpan transaksi utama.
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'invoice_number' => $invoiceNumber,
                'customer_name' => $validated['customer_name'] ?? null,
                'payment_method' => $validated['payment_method'],
                'subtotal' => number_format($totalCents / 100, 2, '.', ''),
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'paid_amount' => number_format($paidCents / 100, 2, '.', ''),
                'change_amount' => number_format(
                    ($paidCents - $totalCents) / 100,
                    2,
                    '.',
                    ''
                ),
                'payment_reference' => $validated['payment_reference'] ?? null,
                'sold_at' => now(),
            ]);

            // Simpan detail transaksi dan kurangi stok.
            foreach ($saleItems as $item) {
                $product = $item['product'];
                $quantity = $item['quantity'];

                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => number_format(
                        $item['unit_price'] / 100,
                        2,
                        '.',
                        ''
                    ),
                    'subtotal' => number_format(
                        $item['subtotal'] / 100,
                        2,
                        '.',
                        ''
                    ),
                ]);

                // Kurangi stok produk.
                $product->decrement('stock', $quantity);

                // Catat pengeluaran stok akibat penjualan.
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'supplier_id' => null,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'notes' => 'Penjualan dengan invoice ' . $invoiceNumber,
                    'occurred_at' => now(),
                ]);
            }

            return $sale;
        });

        // Arahkan pengguna ke halaman detail transaksi.
        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    /**
     * Menampilkan riwayat seluruh penjualan.
     */
    public function history()
    {
        $sales = Sale::with('user')
            ->withCount('items')
            ->latest('sold_at')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    /**
     * Menampilkan detail transaksi penjualan.
     */
    public function show(Sale $sale)
    {
        $sale->load([
            'user',
            'items.product',
        ]);

        return view('sales.show', compact('sale'));
    }
}
