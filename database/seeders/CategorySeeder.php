<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Frozen Food',    'deskripsi' => 'Produk makanan beku seperti nugget, sosis, dan sejenisnya', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Minuman',         'deskripsi' => 'Berbagai jenis minuman dingin dan kemasan',                 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Snack',           'deskripsi' => 'Makanan ringan dan camilan',                                'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Bumbu & Rempah',  'deskripsi' => 'Bumbu masak, rempah-rempah, dan penyedap',                 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Bahan Masak',     'deskripsi' => 'Bahan-bahan dasar untuk memasak',                          'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);
    }
}