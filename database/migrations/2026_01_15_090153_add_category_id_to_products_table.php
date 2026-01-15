<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan relasi kategori.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // 1. Hapus kolom category lama (string) jika ada agar tidak bentrok
            if (Schema::hasColumn('products', 'category')) {
                $table->dropColumn('category');
            }

            // 2. Tambahkan kolom category_id sebagai Foreign Key
            // constrained() otomatis menyambungkan ke tabel 'categories'
            $table->foreignId('category_id')
                  ->nullable() 
                  ->after('price') 
                  ->constrained() 
                  ->onDelete('set null'); 
        });
    }

    /**
     * Balalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Hapus relasi dan kolomnya
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            
            // Kembalikan kolom category lama jika diperlukan
            $table->string('category')->default('Lainnya')->after('price');
        });
    }
};