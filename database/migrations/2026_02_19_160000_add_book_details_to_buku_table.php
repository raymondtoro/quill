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
    Schema::table('buku', function (Blueprint $table) {
        $table->string('isbn')->nullable()->after('judul');
        $table->string('penerbit')->nullable()->after('penulis');
        $table->unsignedInteger('jumlah_halaman')->nullable()->after('tahun_terbit');
        $table->string('bahasa')->nullable()->after('jumlah_halaman');

        // availability
        $table->unsignedInteger('stok')->default(0)->after('bahasa');
    });
}

public function down(): void
{
    Schema::table('buku', function (Blueprint $table) {
        $table->dropColumn([
            'isbn',
            'penerbit',
            'jumlah_halaman',
            'bahasa',
            'stok',
        ]);
    });
}

};
