<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        // Menambah kolom pembayaran setelah kolom status
        $table->enum('pembayaran', ['Belum Lunas', 'Lunas'])
              ->default('Belum Lunas')
              ->after('status');
    });
}

public function down(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        // Menghapus kolom jika migration di-rollback
        $table->dropColumn('pembayaran');
    });
}
};