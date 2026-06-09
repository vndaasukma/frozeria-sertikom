@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    {{-- Header dengan tombol Edit & Hapus di kanan atas --}}
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-slate-50 gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 font-semibold rounded-lg text-sm hover:bg-gray-50 shadow-sm">&larr; Kembali</a>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-100">Detail Barang</span>
                <h2 class="text-2xl font-black text-gray-900 mt-2">{{ $item->nama_barang }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Kelompok Kategori: <span class="font-bold text-gray-700">{{ $item->category->nama_kategori ?? 'Tidak Berkategori' }}</span></p>
            </div>
        </div>

        {{-- Tombol Edit & Hapus di kanan atas sesuai PDF --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('items.edit', $item->id) }}" 
               class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg text-sm shadow-sm">
                Edit Barang
            </a>
            <button onclick="bukaModalHapus('{{ $item->id }}', '{{ addslashes($item->nama_barang) }}')"
                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg text-sm shadow-sm">
                Hapus
            </button>
        </div>
    </div>

    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- Foto Barang --}}
        <div class="flex flex-col items-center justify-center bg-slate-100/60 border border-gray-200 rounded-xl p-6 min-h-[300px]">
            @if($item->foto_barang)
                <img src="{{ asset('storage/' . $item->foto_barang) }}" alt="{{ $item->nama_barang }}" 
                     class="max-w-full max-h-72 object-contain rounded-lg shadow-md bg-white p-2">
            @else
                <div class="text-center text-gray-400">
                    <span class="text-4xl block mb-2">📸</span>
                    <p class="text-xs font-semibold">Tidak ada file lampiran foto untuk produk ini</p>
                </div>
            @endif
        </div>

        {{-- Info Detail Barang --}}
        <div class="flex flex-col justify-between space-y-4">
            <div class="space-y-3.5">
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Jumlah Stok</span>
                    <span class="font-black text-lg {{ $item->jumlah_stok < 20 ? 'text-red-500' : 'text-slate-800' }}">
                        {{ $item->jumlah_stok }} {{ $item->satuan }}
                    </span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Stok Minimum</span>
                    <span class="font-bold text-gray-800 text-sm">{{ $item->stok_minimum }} {{ $item->satuan }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Harga Jual</span>
                    <span class="font-extrabold text-emerald-600 text-base">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Harga Beli</span>
                    <span class="font-bold text-gray-700 text-sm">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Berat / Ukuran</span>
                    <span class="font-semibold text-gray-800 text-sm">{{ $item->berat_ukuran ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="text-gray-400 font-medium text-xs uppercase tracking-wider">Lokasi Simpan</span>
                    <span class="font-bold text-blue-600 text-sm">{{ $item->lokasi_simpan ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="p-6 bg-slate-50 border-t border-gray-100">
        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Produk</h4>
        <p class="text-gray-700 text-sm leading-relaxed bg-white p-4 rounded-lg border border-gray-200">
            {{ $item->deskripsi ?? 'Tidak ada catatan informasi deskripsi tambahan.' }}
        </p>
    </div>
</div>

{{-- Modal Hapus --}}
<div id="modalHapusBarang" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-xl max-w-md w-full shadow-xl border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2"><span>⚠️</span> Hapus barang?</h3>
        <p class="text-gray-600 text-sm mt-3 leading-relaxed">
            Data <span id="namaBarangTarget" class="font-bold text-gray-900"></span> akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="tutupModalHapus()" 
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">
                Batal
            </button>
            <form id="formAksiHapus" method="POST" action="">
                @csrf @method('DELETE')
                <button type="submit" 
                    class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function bukaModalHapus(id, nama) {
        document.getElementById('namaBarangTarget').innerText = nama;
        document.getElementById('formAksiHapus').action = "/items/" + id;
        document.getElementById('modalHapusBarang').style.display = 'flex';
    }
    function tutupModalHapus() {
        document.getElementById('modalHapusBarang').style.display = 'none';
    }
</script>
@endsection