@extends('layouts.app')

@section('content')
<div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manajemen Daftar Kategori</h2>
        <p class="text-xs text-gray-500 mt-1">Kelola rumpun produk makanan beku toko Frozeria.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm">
        + Tambah Kategori
    </a>
</div>

{{-- Search Bar --}}
<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-4">
    <input type="text" id="searchKategori" placeholder="Cari kategori..." 
        class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-gray-50 focus:bg-white outline-none focus:ring-2 focus:ring-blue-500"
        onkeyup="filterKategori()">
</div>

{{-- Tabel Kategori Bergaris Berpetak dengan Tombol Kotak Solid --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
    <table class="w-full text-left border-collapse border border-gray-300" id="tabelKategori">
        <thead>
            <tr class="bg-slate-100 border-b border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider">
                <th class="p-4 border border-gray-300">Nama Kelompok Kategori</th>
                <th class="p-4 border border-gray-300">Jumlah Relasi Barang</th>
                <th class="p-4 border border-gray-300">Dibuat</th>
                <th class="p-4 border border-gray-300 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-300 text-sm text-gray-600">
            @forelse($categories as $cat)
            <tr class="hover:bg-slate-50 transition kategori-row">
                <td class="p-4 border border-gray-300 font-bold text-gray-900 nama-kategori">{{ $cat->nama_kategori }}</td>
                <td class="p-4 border border-gray-300 font-semibold text-slate-700">{{ $cat->items_count }} Barang</td>
                <td class="p-4 border border-gray-300 text-gray-500">{{ $cat->created_at->format('j M Y') }}</td>
                <td class="p-4 border border-gray-300 text-center space-x-1">
                    {{-- Transformasi Tombol Kotak Solid --}}
                    <a href="{{ route('categories.edit', $cat->id) }}" class="inline-block bg-amber-500 text-white px-3 py-1.5 rounded shadow-sm hover:bg-amber-600 text-xs font-bold">Edit</a>
                    <button onclick="bukaModalHapusKategori('{{ $cat->id }}', '{{ $cat->nama_kategori }}')" class="bg-red-600 text-white px-3 py-1.5 rounded shadow-sm hover:bg-red-700 text-xs font-bold cursor-pointer">Hapus</button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-8 text-center text-gray-400 font-medium border border-gray-300">Belum ada master kategori di database.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-300 bg-slate-50">
        <p class="text-xs text-gray-500">{{ $categories->count() }} kategori terdaftar</p>
    </div>
</div>

{{-- Modal Hapus Kategori --}}
<div id="modalHapusKategori" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-xl max-w-md w-full shadow-xl border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2"><span>⚠</span> Hapus kategori master?</h3>
        <p class="text-gray-600 text-sm mt-3 leading-relaxed">Kategori master <span id="namaKategoriTarget" class="font-bold text-gray-900"></span> akan dihapus dari sistem. Barang yang terkait akan menjadi tidak berkategori.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button onclick="tutupModalHapusKategori()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">Batal</button>
            <form id="formAksiHapusKategori" method="POST" action="">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
    function bukaModalHapusKategori(id, nama) {
        document.getElementById('namaKategoriTarget').innerText = nama;
        document.getElementById('formAksiHapusKategori').action = "/categories/" + id;
        document.getElementById('modalHapusKategori').style.display = 'flex';
    }
    function tutupModalHapusKategori() {
        document.getElementById('modalHapusKategori').style.display = 'none';
    }
    function filterKategori() {
        const keyword = document.getElementById('searchKategori').value.toLowerCase();
        const rows = document.querySelectorAll('.kategori-row');
        rows.forEach(row => {
            const nama = row.querySelector('.nama-kategori').innerText.toLowerCase();
            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    }
</script>
@endsection