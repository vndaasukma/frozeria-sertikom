<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Membuat Primary Key otomatis (BigInt)
            $table->string('nama_kategori'); // VARCHAR untuk nama
            $table->text('deskripsi')->nullable(); // TEXT, nullable berarti boleh kosong (opsional di form)
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};