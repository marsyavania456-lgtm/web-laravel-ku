<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kode')->unique();
            $table->integer('total');
            $table->string('status')->default('pending'); // pending, diproses, selesai, ditolak
            $table->string('metode_bayar')->default('COD'); // COD, Transfer
            $table->string('nama_penerima')->nullable();
            $table->text('alamat_kirim')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('transaksi_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained()->onDelete('cascade');
            $table->foreignId('produk_id')->constrained();
            $table->integer('qty');
            $table->integer('harga');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('transaksi_details');
        Schema::dropIfExists('transaksis');
    }
};