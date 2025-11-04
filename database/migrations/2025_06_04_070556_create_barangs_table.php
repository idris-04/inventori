<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id(); // unsignedBigInteger primary key
            $table->foreignId('kategori_id')
                ->nullable()
                ->constrained('kategori_barangs')
                ->onDelete('set null');
            $table->string('kode_barang');
            $table->string('nama_barang');
            $table->string('merk_type')->nullable();
            $table->string('no_sertifikat')->nullable();
            $table->string('bahan')->nullable();
            $table->string('asal_perolehan')->nullable();
            $table->string('tahun_perolehan')->nullable();
            $table->string('ukuran_konstruksi')->nullable();
            $table->string('satuan')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('jumlah_barang')->nullable();
            $table->integer('harga_barang')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->engine = 'InnoDB';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
