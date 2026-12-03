
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi penjualan
            $table->foreignId('sale_id')
                ->constrained('sales')
                ->cascadeOnDelete();

            // Relasi ke produk
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Salinan informasi produk saat transaksi
            $table->string('product_name');
            $table->string('sku');

            // Jumlah dan harga produk
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();

            // Indeks untuk pencarian detail berdasarkan produk
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
