<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemasok', function (Blueprint $table) {
            $table->string('email')->nullable()->after('alamat');
            $table->string('kontak_person')->nullable()->after('email');
            $table->text('catatan')->nullable()->after('kontak_person');
        });
    }

    public function down(): void
    {
        Schema::table('pemasok', function (Blueprint $table) {
            $table->dropColumn(['email', 'kontak_person', 'catatan']);
        });
    }
};
