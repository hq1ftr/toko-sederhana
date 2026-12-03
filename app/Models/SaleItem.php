<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'product_name',
        'sku',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    // Detail penjualan dimiliki satu transaksi
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    // Detail penjualan terhubung dengan satu produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
