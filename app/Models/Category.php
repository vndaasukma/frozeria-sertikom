<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    // Mendaftarkan kolom sesuai dengan file migrasi nomor 4 Anda
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Relasi One-to-Many ke tabel items
    public function items()
    {
        return $this->hasMany(Item::class, 'category_id', 'id');
    }
}