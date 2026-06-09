<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'category_id',
        'nama_barang',
        'foto_barang',
        'jumlah_stok',
        'stok_minimum',
        'satuan',
        'harga_beli',
        'harga_jual',
        'berat_ukuran',
        'lokasi_simpan',
        'deskripsi',
    ];

    // Menghubungkan barang ke kategori master
    public function category()
    {
        // Menggunakan nama_kategori sebagai data pengaman jika induk kategori kosong
        return $this->belongsTo(Category::class, 'category_id', 'id')->withDefault([
            'nama_kategori' => 'Tidak Berkategori'
        ]);
    }
}