@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    {{-- Header Halaman Utama --}}
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">Panduan Penggunaan Sistem</h2>
    </div>

    {{-- KOTAK 1: Cara menambah barang baru --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
        <h3 class="text-base font-bold text-gray-900">Cara menambah barang baru</h3>
        <ul class="space-y-3 text-sm text-gray-600">
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">1</span>
                <span>Buka halaman <strong class="text-gray-900 font-bold">Dashboard</strong>, klik tombol <strong class="text-gray-900 font-bold">+ Tambah Barang</strong> di kanan atas.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">2</span>
                <span>Unggah foto barang (opsional), lalu isi formulir: nama, kategori, satuan, jumlah stok, harga, dan lainnya.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">3</span>
                <span>Klik <strong class="text-gray-900 font-bold">Simpan Barang</strong>. Barang akan muncul di daftar dashboard.</span>
            </li>
        </ul>
    </div>

    {{-- KOTAK 2: Cara update stok barang masuk --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
        <h3 class="text-base font-bold text-gray-900">Cara update stok barang masuk</h3>
        <ul class="space-y-3 text-sm text-gray-600">
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">1</span>
                <span>Temukan barang di dashboard menggunakan kolom pencarian atau filter kategori.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">2</span>
                <span>Klik tombol <strong class="text-gray-900 font-bold">Edit</strong> pada baris barang tersebut.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">3</span>
                <span>Ubah nilai <strong class="text-gray-900 font-bold">Jumlah stok</strong> sesuai kondisi saat ini, lalu klik <strong class="text-gray-900 font-bold">Simpan Barang</strong>.</span>
            </li>
        </ul>
    </div>

    {{-- KOTAK 3: Cara mengelola kategori --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
        <h3 class="text-base font-bold text-gray-900">Cara mengelola kategori</h3>
        <ul class="space-y-3 text-sm text-gray-600">
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">1</span>
                <span>Buka halaman <strong class="text-gray-900 font-bold">Kategori</strong> dari navigasi atas.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">2</span>
                <span>Tambah, edit, atau hapus kategori sesuai kebutuhan toko.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="flex-shrink-0 bg-white text-gray-700 border border-gray-300 w-6 h-6 flex items-center justify-center rounded text-xs font-bold mt-0.5">3</span>
                <span>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak berkategori.</span>
            </li>
        </ul>
    </div>

    {{-- KOTAK 4: Catatan Satuan Bebas dengan Ikon Jam --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center gap-3 text-sm text-gray-600">
        <div class="flex-shrink-0 text-gray-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <span>Satuan barang diisi bebas sesuai kebutuhan — misalnya: <strong class="text-gray-900 font-bold">pcs, pack, box, kg, liter</strong>, dan lain-lain.</span>
    </div>

    {{-- KOTAK INDIKATOR PROFIL: Detail Informasi Mahasiswa Resmi Terkalibrasi --}}
    <div class="bg-slate-900 text-slate-100 p-6 rounded-xl shadow-md border-t-4 border-t-amber-500">
        <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
            <span>🛡</span> Profil Pengembang Aplikasi
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <tbody class="divide-y divide-slate-800">
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400 w-56">Nama Lengkap Pengembang</td>
                        <td class="py-2.5 text-white font-bold">: Vinda Ambitha Sukma</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Nomor Induk Mahasiswa (NIM)</td>
                        <td class="py-2.5 text-white font-semibold">: 2331740033</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Program Studi / Jurusan</td>
                        <td class="py-2.5 text-white">: DIII-Teknologi Informasi</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Perguruan Tinggi Asal</td>
                        <td class="py-2.5 text-white">: Politeknik Negeri Malang</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Alamat Rumah Tinggal</td>
                        <td class="py-2.5 text-white">: Lumajang, Jawa Timur</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Nomor Kontak Gawai / HP</td>
                        <td class="py-2.5 text-white">: 085850957549</td>
                    </tr>
                    <tr>
                        <td class="py-2.5 font-semibold text-slate-400">Alamat Korespondensi Email</td>
                        <td class="py-2.5 text-white">: vndbta@gmail.com</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection