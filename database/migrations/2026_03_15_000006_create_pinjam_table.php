<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjam', function (Blueprint $table) {
            $table->id();
            $table->string('no_pinjam')->unique();
            $table->timestamp('tgl_pinjam')->useCurrent();
            $table->string('id_booking')->nullable();
            $table->unsignedBigInteger('id_user');
            $table->decimal('total_denda', 10, 2)->default(0);
            $table->unsignedBigInteger('id_petugas_pinjam')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjam');
    }
};
