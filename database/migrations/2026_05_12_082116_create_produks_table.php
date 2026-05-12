<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('kategori'); // Keripik, Coklat, Minuman, Kacang
            $table->integer('harga');
            $table->integer('stok')->default(0);
            $table->string('gambar')->nullable();
            // Informasi Nutrisi
            $table->integer('kalori')->default(0);
            $table->decimal('protein', 5, 1)->default(0);
            $table->decimal('karbohidrat', 5, 1)->default(0);
            $table->decimal('lemak', 5, 1)->default(0);
            $table->decimal('serat', 5, 1)->default(0);
            // Diet Tags (JSON): low-calorie, gluten-free, high-protein, vegan
            $table->json('diet_tags')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('produks');
    }
};