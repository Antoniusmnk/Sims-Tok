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
        Schema::create('mutasi_stok', function (Blueprint $table) {
            $table->id('id_mutasi');
            $table->string('kode', 20)->unique()->nullable();
            $table->date('tanggal');
            $table->foreignId('id_material')
                ->constrained('material', 'id_material')
                ->restrictOnDelete();
            $table->enum('jenis', ['Masuk', 'Keluar', 'Penyesuaian']);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('nilai', 15, 2)->default(0);
            $table->string('referensi', 50);
            $table->boolean('terkunci')->default(true);
            $table->timestamps();
        });

        Schema::create('penyesuaian_stok', function (Blueprint $table) {
            $table->id('id_penyesuaian');
            $table->date('tanggal');
            $table->foreignId('id_material')
                ->constrained('material', 'id_material')
                ->restrictOnDelete();
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete();
            $table->decimal('stok_sebelum', 12, 2);
            $table->decimal('stok_sesudah', 12, 2);
            $table->string('alasan', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->cascadeOnDelete();
            $table->foreignId('id_material')
                ->nullable()
                ->constrained('material', 'id_material')
                ->nullOnDelete();
            $table->string('jenis', 50);
            $table->text('pesan');
            $table->timestamp('waktu');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete();
            $table->timestamp('waktu');
            $table->string('aktivitas');
            $table->string('data_ref', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('penyesuaian_stok');
        Schema::dropIfExists('mutasi_stok');
    }
};
