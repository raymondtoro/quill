<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koleksi_buku', function (Blueprint $table) {
            $table->id();

            $table->foreignId('koleksi_id')
                  ->constrained('koleksi')
                  ->cascadeOnDelete();

            $table->foreignId('buku_id')
                  ->constrained('buku')
                  ->cascadeOnDelete();

            $table->timestamps();

            // Prevent duplicate book inside same koleksi
            $table->unique(['koleksi_id', 'buku_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koleksi_buku');
    }
};