<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Memasukkan data kategori menggunakan nama kolom baru Anda
        $ayam = Category::create(['nama_kategori' => 'Ayam', 'deskripsi' => 'Olahan daging ayam beku']);
        $sapi = Category::create(['nama_kategori' => 'Sapi', 'deskripsi' => 'Olahan daging sapi']);
        $seafood = Category::create(['nama_kategori' => 'Seafood', 'deskripsi' => 'Olahan makanan laut beku']);
        $sayuran = Category::create(['nama_kategori' => 'Sayuran', 'deskripsi' => 'Sayur dan buah beku']);

        // 2. Memasukkan data barang stok opname
        Item::create([
            'category_id' => $ayam->id,
            'nama_barang' => 'Ayam nugget crispy',
            'satuan' => 'pcs',
            'jumlah_stok' => 120,
            'stok_minimum' => 20,
            'harga_jual' => 35000,
            'harga_beli' => 28000,
            'berat_ukuran' => '500 gram',
            'lokasi_simpan' => 'Rak A-3',
            'deskripsi' => 'Nugget ayam dengan lapisan tepung crispy.'
        ]);

        Item::create([
            'category_id' => $sapi->id,
            'nama_barang' => 'Sosis sapi premium',
            'satuan' => 'pack',
            'jumlah_stok' => 15,
            'stok_minimum' => 20,
            'harga_jual' => 28000,
            'harga_beli' => 22000,
            'berat_ukuran' => '400 gram',
            'lokasi_simpan' => 'Freezer B-1',
            'deskripsi' => 'Sosis sapi premium isi 10 pcs.'
        ]);

        Item::create([
            'category_id' => $seafood->id,
            'nama_barang' => 'Dim sum udang',
            'satuan' => 'box',
            'jumlah_stok' => 0,
            'stok_minimum' => 20,
            'harga_jual' => 45000,
            'harga_beli' => 35000,
            'berat_ukuran' => '350 gram',
            'lokasi_simpan' => 'Freezer A-1',
            'deskripsi' => 'Dim sum premium isi 12 pcs dengan saus.'
        ]);
    }
}