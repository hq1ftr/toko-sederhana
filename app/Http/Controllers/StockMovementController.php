<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    /**
     * Menampilkan riwayat pergerakan stok.
     */
    public function index()
    {
        $movements = StockMovement::with([
            'product',
            'user',
            'supplier',
        ])
            ->latest('occurred_at')
            ->paginate(10);

        return view('stock_movements.index', compact('movements'));
    }

    /**
     * Menampilkan form transaksi stok masuk.
     */
    public function createIn()
    {
        $products = Product::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stock_movements.create', [
            'products' => $products,
            'suppliers' => $suppliers,
            'type' => 'in',
        ]);
    }

    /**
     * Menampilkan form transaksi stok keluar.
     */
    public function createOut()
    {
        $products = Product::orderBy('name')->get();
        $suppliers = collect();

        return view('stock_movements.create', [
            'products' => $products,
            'suppliers' => $suppliers,
            'type' => 'out',
        ]);
    }

    /**
     * Memproses transaksi stok masuk atau keluar.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'type' => [
                'required',
                Rule::in(['in', 'out']),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'supplier_id' => [
                'nullable',
                'required_if:type,in',
                'exists:suppliers,id',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'occurred_at' => [
                'required',
                'date',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $validated['type'] === 'out' &&
                $product->stock < $validated['quantity']
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia: '
                        . $product->stock,
                ]);
            }

            if ($validated['type'] === 'in') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'supplier_id' => $validated['type'] === 'in'
                    ? ($validated['supplier_id'] ?? null)
                    : null,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'] ?? null,
                'occurred_at' => $validated['occurred_at'],
            ]);
        });

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
