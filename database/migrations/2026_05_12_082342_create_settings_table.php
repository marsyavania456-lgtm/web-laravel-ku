<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko')->default('SnackJoy');
            $table->string('tagline')->default('Cemilan Enak, Mood Jadi Naik!');
            $table->integer('biaya_layanan')->default(2000);
            $table->integer('ongkos_kirim')->default(15000);
            $table->string('no_rekening')->nullable();
            $table->string('nama_rekening')->nullable();
            $table->string('nama_bank')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('settings');
    }
};