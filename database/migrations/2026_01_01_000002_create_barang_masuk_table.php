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
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id('id_masuk');
            $table->string('no_surat_jalan', 50);
            $table->date('tanggal');
            $table->foreignId('id_pemasok')
                ->constrained('pemasok', 'id_pemasok')
                ->restrictOnDelete();
            $table->foreignId('id_material')
                ->constrained('material', 'id_material')
                ->restrictOnDelete();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete();
            $table->decimal('jumlah', 12, 2);
            $table->decimal('harga_satuan', 15, 2);
            $table->enum('kondisi', ['Baik', 'Retur']);
            $table->text('catatan')->nullable();
            $table->boolean('terkunci')->default(true);
            $table->boolean('is_offline_sync')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};
