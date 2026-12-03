
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // Pengguna atau kasir yang mencatat transaksi
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nomor invoice transaksi
            $table->string('invoice_number')->unique();

            // Informasi pelanggan bersifat opsional
            $table->string('customer_name')->nullable();

            // Metode pembayaran: cash atau non_cash
            $table->string('payment_method', 20);

            // Informasi nominal transaksi
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);
            $table->decimal('paid_amount', 12, 2);
            $table->decimal('change_amount', 12, 2)->default(0);

            // Referensi transfer atau QRIS, jika ada
            $table->string('payment_reference')->nullable();

            // Waktu transaksi penjualan
            $table->timestamp('sold_at');

            $table->timestamps();

            // Indeks untuk pencarian riwayat penjualan
            $table->index('sold_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
