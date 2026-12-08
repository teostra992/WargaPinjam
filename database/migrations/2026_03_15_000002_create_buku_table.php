<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul_buku', 128); // Nama barang
            $table->unsignedBigInteger('id_kategori');
            $table->string('pengarang', 64)->nullable(); // Merk / Penanggung jawab
            $table->string('penerbit', 64)->nullable(); // Kondisi / Posisi penyimpanan
            $table->year('tahun_terbit')->default(date('Y')); // Tahun pengadaan
            $table->string('isbn', 64)->nullable(); // Kode inventaris / Barcode
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('dipinjam')->default(0);
            $table->unsignedInteger('dibooking')->default(0);
            $table->string('image', 256)->default('cover-buku/book-default-cover.jpg');
            $table->timestamps();

            $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
