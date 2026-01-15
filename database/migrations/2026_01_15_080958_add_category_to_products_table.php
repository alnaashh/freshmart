<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Kita gunakan foreignId agar terhubung secara resmi ke tabel categories
            $table->foreignId('category_id')
                  ->nullable() 
                  ->after('price') 
                  ->constrained('categories') 
                  ->onDelete('set null'); // Jika kategori dihapus, produk tetap ada (kategori jadi null)
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Hapus relasi dan kolomnya jika migrasi dibatalkan
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};