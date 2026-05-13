<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        // Menambahkan kolom user_id setelah kolom id
        // unsignedBigInteger digunakan karena ID di tabel users biasanya tipe ini
        $table->unsignedBigInteger('user_id')->nullable()->after('id');

        // Opsional: Menghubungkan user_id ke tabel users (Foreign Key)
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        // Menghapus foreign key dan kolom jika rollback
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}
};