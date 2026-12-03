<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'customer_name',
        'payment_method',
        'subtotal',
        'total',
        'paid_amount',
        'change_amount',
        'payment_reference',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    // Setiap transaksi dimiliki satu pengguna/kasir
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Setiap transaksi memiliki banyak detail produk
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
