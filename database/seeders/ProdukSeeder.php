<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        Produk::create([
            'nama_produk' => 'Roti Bakar',
            'harga' => 15000,
            'stok' => 20,
            'id_kategori' => 1 // sesuai kategori pertama
        ]);

        Produk::create([
            'nama_produk' => 'Es Teh Manis',
            'harga' => 5000,
            'stok' => 50,
            'id_kategori' => 2 // sesuai kategori kedua
        ]);
    }
}
