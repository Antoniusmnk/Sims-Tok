<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id('id_proyek');
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->enum('jenis', ['Proyek', 'Gudang']);
            $table->string('penanggung_jawab')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('estimasi_selesai')->nullable();
            $table->string('alamat')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('pemasok', function (Blueprint $table) {
            $table->id('id_pemasok');
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('telepon', 30);
            $table->text('alamat');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('material', function (Blueprint $table) {
            $table->id('id_material');
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->string('kategori', 100)->nullable();
            $table->string('satuan', 50);
            $table->decimal('stok_minimum', 12, 2)->default(0);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('stok_saat_ini', 12, 2)->default(0);
            $table->foreignId('id_lokasi')
                ->nullable()
                ->constrained('proyek', 'id_proyek')
                ->nullOnDelete();
            $table->enum('status', ['Aman', 'Menipis', 'Kritis', 'Nonaktif'])->default('Aman');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material');
        Schema::dropIfExists('pemasok');
        Schema::dropIfExists('proyek');
    }
};
