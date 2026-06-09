@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
        <h2 class="text-xl font-bold text-gray-800">
            {{ isset($item) ? 'Edit Data / Update Stok Barang' : 'Tambah Barang Baru' }}
        </h2>
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-blue-600 font-semibold">&larr; Kembali ke Dashboard</a>
    </div>

    <form action="{{ isset($item) ? route('items.update', $item->id) : route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if(isset($item)) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Barang</label>
            <div class="flex items-center gap-4 p-4 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                @if(isset($item) && $item->foto_barang)
                    <img src="{{ asset('storage/' . $item->foto_barang) }}" class="w-20 h-20 object-cover rounded-lg border bg-white">
                @endif
                <div class="flex-1">
                    <input type="file" name="foto_barang" 
                        class="text-sm text-gray-500 cursor-pointer
                               file:mr-4 file:py-2 file:px-4
                               file:rounded-lg file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-50 file:text-blue-700
                               hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Format file diizinkan: JPG, JPEG, PNG. Maksimal 2MB.</p>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Barang *</label>
            <input type="text" name="nama_barang" value="{{ $item->nama_barang ?? old('nama_barang') }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Produk *</label>
                <select name="category_id" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
                    <option value="">Pilih Kelompok Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (isset($item) && $item->category_id == $cat->id) ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Satuan Barang *</label>
                <input type="text" name="satuan" placeholder="Contoh: pcs, pack, box" value="{{ $item->satuan ?? old('satuan') }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Kuantitas Stok *</label>
                <input type="number" name="jumlah_stok" min="0" value="{{ $item->jumlah_stok ?? old('jumlah_stok', 0) }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Batas Stok Minimum *</label>
                <input type="number" name="stok_minimum" min="0" value="{{ $item->stok_minimum ?? old('stok_minimum', 20) }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
            </div>
        </div>

        {{-- MODIFIKASI: Mengubah tipe input dari number ke text agar dapat menampung format Rupiah --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Jual Toko *</label>
                <input type="text" name="harga_jual" id="harga_jual" 
                       value="{{ old('harga_jual', isset($item) ? $item->harga_jual : '') }}" 
                       placeholder="Contoh: Rp. 35.000" required 
                       class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Modal Beli Kulakan *</label>
                <input type="text" name="harga_beli" id="harga_beli" 
                       value="{{ old('harga_beli', isset($item) ? $item->harga_beli : '') }}" 
                       placeholder="Contoh: Rp. 25.000" required 
                       class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Berat / Ukuran Kemasan</label>
                <input type="text" name="berat_ukuran" placeholder="Contoh: 500 gram" value="{{ $item->berat_ukuran ?? old('berat_ukuran') }}" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Lokasi Tata Letak Simpan</label>
                <input type="text" name="lokasi_simpan" placeholder="Contoh: Rak A-3, Freezer Utama" value="{{ $item->lokasi_simpan ?? old('lokasi_simpan') }}" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Tambahan Produk</label>
            <textarea name="deskripsi" rows="4" placeholder="Tuliskan spesifikasi produk..." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white">{{ $item->deskripsi ?? old('deskripsi') }}</textarea>
        </div>

        <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg text-sm hover:bg-gray-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm hover:bg-blue-700">
                {{ isset($item) ? 'Simpan Perubahan' : 'Daftarkan Barang' }}
            </button>
        </div>
    </form>
</div>

{{-- JAVASCRIPT AUTOMATIC MASKING FORMAT RUPIAH --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hargaJual = document.getElementById('harga_jual');
        const hargaBeli = document.getElementById('harga_beli');

        // Fungsi memformat string mentah menjadi format mata uang Rupiah
        function formatRupiah(angka, prefix) {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split   = number_string.split(','),
                sisa     = split[0].length % 3,
                rupiah   = split[0].substr(0, sisa),
                ribuan   = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }

        // Pemicu format otomatis saat komponen form pertama kali dimuat (Edit Mode / Validation Old Flash)
        if (hargaJual.value) hargaJual.value = formatRupiah(hargaJual.value, 'Rp. ');
        if (hargaBeli.value) hargaBeli.value = formatRupiah(hargaBeli.value, 'Rp. ');

        // Pemicu interaktif saat pengguna menekan tombol keyboard
        hargaJual.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value, 'Rp. ');
        });

        hargaBeli.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value, 'Rp. ');
        });
    });
</script>
@endsection