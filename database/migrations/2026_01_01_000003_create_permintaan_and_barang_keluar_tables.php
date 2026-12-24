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
        Schema::create('permintaan', function (Blueprint $table) {
            $table->id('id_permintaan');
            $table->string('kode', 20)->unique();
            $table->date('tanggal');
            $table->date('tgl_dibutuhkan')->nullable();
            $table->foreignId('id_mandor')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete();
            $table->foreignId('id_proyek')
                ->constrained('proyek', 'id_proyek')
                ->restrictOnDelete();
            $table->foreignId('id_verifikator')
                ->nullable()
                ->constrained('pengguna', 'id_pengguna')
                ->nullOnDelete();
            $table->enum('status', ['Draft', 'Menunggu Verifikasi', 'Disetujui', 'Ditolak', 'Selesai'])
                ->default('Menunggu Verifikasi');
            $table->text('catatan_kebutuhan')->nullable();
            $table->text('catatan_penolakan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_permintaan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_permintaan')
                ->constrained('permintaan', 'id_permintaan')
                ->cascadeOnDelete();
            $table->foreignId('id_material')
                ->constrained('material', 'id_material')
                ->restrictOnDelete();
            $table->decimal('jumlah_diminta', 12, 2);
            $table->decimal('jumlah_disetujui', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id('id_keluar');
            $table->string('kode', 20)->unique();
            $table->date('tanggal');
            $table->foreignId('id_permintaan')
                ->constrained('permintaan', 'id_permintaan')
                ->restrictOnDelete();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete();
            $table->text('keterangan_penggunaan');
            $table->boolean('terkunci')->default(true);
            $table->timestamps();
        });

        Schema::create('detail_keluar', function (Blueprint $table) {
            $table->id('id_detail_keluar');
            $table->foreignId('id_keluar')
                ->constrained('barang_keluar', 'id_keluar')
                ->cascadeOnDelete();
            $table->foreignId('id_material')
                ->constrained('material', 'id_material')
                ->restrictOnDelete();
            $table->decimal('jumlah', 12, 2);
            $table->decimal('harga_satuan', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_keluar');
        Schema::dropIfExists('barang_keluar');
        Schema::dropIfExists('detail_permintaan');
        Schema::dropIfExists('permintaan');
    }
};
