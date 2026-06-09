<?php
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

// Menggunakan Class Anonymous resmi Livewire v4 secara utuh
new class extends Component {
    use WithPagination;

    // Properti State Reactive Livewire
    public $search = '';
    public $category = '';
    
    // Properti khusus untuk mengontrol Modal Hapus langsung dari Livewire
    public $modalTerbuka = false;
    public $idBarangTarget;
    public $namaBarangTarget;

    // Otomatis reset ke halaman 1 saat pencarian dihapus/diubah agar dashboard segar kembali
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    // Fungsi pemicu saat tombol "Hapus" di tabel diklik
    public function konfirmasiHapus($id, $nama)
    {
        $this->idBarangTarget = $id;
        $this->namaBarangTarget = $nama;
        $this->modalTerbuka = true;
    }

    public function tutupModal()
    {
        $this->modalTerbuka = false;
        $this->reset(['idBarangTarget', 'namaBarangTarget']);
    }

    // Eksekuensi hapus data via Livewire tanpa refresh halaman
    public function hapusData()
    {
        $item = Item::find($this->idBarangTarget);
        
        if ($item) {
            // Hapus foto fisik di storage jika ada
            if ($item->foto_barang) {
                Storage::disk('public')->delete($item->foto_barang);
            }
            
            // Hapus rekaman di database
            $item->delete();
            
            // Kirim pesan sukses ke session layout
            session()->flash('success', 'Produk makanan beku berhasil dihapus dari sistem.');
        }

        // Tutup modal kembali
        $this->tutupModal();
    }

    public function render()
    {
        // Kalkulasi statistik 4 card info utama dengan visual baru
        $totalBarang = Item::count();
        $totalKategori = Category::count();
        $stokMenipis = Item::where('jumlah_stok', '<', 20)->where('jumlah_stok', '>', 0)->count();
        $stokHabis = Item::where('jumlah_stok', 0)->count();

        // Pembangunan query pencarian
        $query = Item::with('category');

        if ($this->search != '') {
            $query->where('nama_barang', 'like', '%' . $this->search . '%');
        }

        if ($this->category != '') {
            $query->where('category_id', $this->category);
        }

        return $this->view([
            'items' => $query->paginate(10), // Dikunci maksimal tampil 10 barang per halaman sesuai petunjuk jobsheet
            'categories' => Category::all(),
            'totalBarang' => $totalBarang,
            'totalKategori' => $totalKategori,
            'stokMenipis' => $stokMenipis,
            'stokHabis' => $stokHabis,
        ]);
    }
};
?>

<div class="w-full">
    {{-- 4 Card Info Desain Modern Gradasi Soft + Ragam Ikon SVG --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        {{-- Card 1: Total Barang --}}
        <div class="bg-gradient-to-br from-blue-50 to-white p-5 rounded-2xl shadow-sm border border-blue-100 flex items-center justify-between relative overflow-hidden transition hover:shadow-md">
            <div>
                <h4 class="text-xs font-bold text-blue-600 uppercase tracking-wider">Total Barang</h4>
                <p class="text-3xl font-black text-gray-900 mt-2">{{ $totalBarang }} <span class="text-xs font-normal text-gray-500">Item</span></p>
            </div>
            <div class="p-3 bg-blue-500/10 rounded-xl text-blue-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>

        {{-- Card 2: Total Kategori --}}
        <div class="bg-gradient-to-br from-emerald-50 to-white p-5 rounded-2xl shadow-sm border border-emerald-100 flex items-center justify-between relative overflow-hidden transition hover:shadow-md">
            <div>
                <h4 class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Total Kategori</h4>
                <p class="text-3xl font-black text-gray-900 mt-2">{{ $totalKategori }} <span class="text-xs font-normal text-gray-500">Kategori</span></p>
            </div>
            <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>

        {{-- Card 3: Stok Menipis --}}
        <div class="bg-gradient-to-br from-amber-50 to-white p-5 rounded-2xl shadow-sm border border-amber-100 flex items-center justify-between relative overflow-hidden transition hover:shadow-md">
            <div>
                <h4 class="text-xs font-bold text-amber-600 uppercase tracking-wider">Stok Menipis (&lt; 20)</h4>
                <p class="text-3xl font-black text-amber-700 mt-2">{{ $stokMenipis }} <span class="text-xs font-normal text-amber-600">Item</span></p>
            </div>
            <div class="p-3 bg-amber-500/10 rounded-xl text-amber-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>

        {{-- Card 4: Stok Habis --}}
        <div class="bg-gradient-to-br from-red-50 to-white p-5 rounded-2xl shadow-sm border border-red-100 flex items-center justify-between relative overflow-hidden transition hover:shadow-md">
            <div>
                <h4 class="text-xs font-bold text-red-600 uppercase tracking-wider">Stok Habis (0)</h4>
                <p class="text-3xl font-black text-red-700 mt-2">{{ $stokHabis }} <span class="text-sm font-normal text-red-600">Item</span></p>
            </div>
            <div class="p-3 bg-red-500/10 rounded-xl text-red-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Kotak Live Search & Filter --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="w-full md:w-auto flex flex-wrap items-center gap-3">
            <input type="text" wire:model.live="search" placeholder="Ketik untuk cari barang secara realtime..."
                class="border border-gray-300 rounded-lg px-4 py-2 text-sm bg-gray-50 focus:bg-white outline-none w-full sm:w-80">
            
            <select wire:model.live="category" class="border border-gray-300 rounded-lg px-4 py-2 text-sm bg-gray-50 focus:bg-white outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <a href="{{ route('items.create') }}" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white text-center px-5 py-2 rounded-lg text-sm font-semibold shadow-sm">+ Tambah Barang</a>
    </div>

    {{-- Tabel Inventaris dengan Pelacak wire:key --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-slate-100 border-b border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-wider">
                        <th class="p-4 border border-gray-300">Nama Barang</th>
                        <th class="p-4 border border-gray-300">Kategori</th>
                        <th class="p-4 border border-gray-300 text-center">Status & Jumlah Stok</th>
                        <th class="p-4 border border-gray-300">Satuan</th>
                        <th class="p-4 border border-gray-300">Harga Jual</th>
                        <th class="p-4 border border-gray-300 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 text-sm text-gray-600">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50 transition" wire:key="barang-row-{{ $item->id }}">
                        <td class="p-4 border border-gray-300 font-semibold text-gray-900">{{ $item->nama_barang }}</td>
                        <td class="p-4 border border-gray-300">
                            <span class="bg-slate-100 text-slate-800 text-xs font-medium px-2.5 py-1 rounded-md border border-slate-300">
                                {{ $item->category->nama_kategori ?? 'Tidak Berkategori' }}
                            </span>
                        </td>
                        
                        <td class="p-4 border border-gray-300 text-center">
                            @if($item->jumlah_stok == 0)
                                <span class="inline-block bg-red-100 text-red-700 text-xs font-black px-3 py-1 rounded-full border border-red-300 w-28">0 (KOSONG)</span>
                            @elseif($item->jumlah_stok < 20)
                                <span class="inline-block bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-300 w-28">{{ $item->jumlah_stok }} (MENIPIS)</span>
                            @else
                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-300 w-28">{{ $item->jumlah_stok }} (AMAN)</span>
                            @endif
                        </td>

                        <td class="p-4 border border-gray-300">{{ $item->satuan }}</td>
                        <td class="p-4 border border-gray-300 font-medium text-gray-900">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td class="p-4 border border-gray-300 text-center space-x-1">
                            <a href="{{ route('items.show', $item->id) }}" class="inline-block bg-blue-600 text-white px-3 py-1.5 rounded shadow-sm hover:bg-blue-700 text-xs font-bold">Detail</a>
                            <a href="{{ route('items.edit', $item->id) }}" class="inline-block bg-amber-500 text-white px-3 py-1.5 rounded shadow-sm hover:bg-amber-600 text-xs font-bold">Edit</a>
                            <button type="button" wire:click="konfirmasiHapus('{{ $item->id }}', '{{ addslashes($item->nama_barang) }}')" class="bg-red-600 text-white px-3 py-1.5 rounded shadow-sm hover:bg-red-700 text-xs font-bold cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-400 font-medium border border-gray-300">Tidak ada produk makanan beku yang cocok dengan kriteria pencarian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- REVISI FINAL: MODIFIKASI FOOTER PAGINATION PERSIS 100% SEPERTI DI JOBSHEET --}}
        <div class="p-4 border-t border-gray-300 bg-slate-50 flex flex-col sm:flex-row items-center justify-between gap-4">
            {{-- Sisi Kiri: Teks Keterangan Menampilkan Barang --}}
            <p class="text-sm text-gray-600 font-medium">
                Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} dari {{ $items->total() }} barang
            </p>

            {{-- Sisi Kanan: Nomor Halaman dengan teks < Prev dan Next > Kotak Abu-abu --}}
            @if ($items->hasPages())
                <nav role="navigation" class="flex items-center space-x-1 text-sm">
                    {{-- Tombol Previous --}}
                    @if ($items->onFirstPage())
                        <span class="px-3 py-1.5 bg-gray-50 text-gray-400 border border-gray-300 rounded font-medium cursor-not-allowed select-none">&lsaquo; Prev</span>
                    @else
                        <button type="button" wire:click="previousPage" class="px-3 py-1.5 bg-white text-gray-700 hover:bg-slate-100 border border-gray-300 rounded font-medium transition cursor-pointer">&lsaquo; Prev</button>
                    @endif

                    {{-- Loop Deretan Angka Halaman --}}
                    @foreach (range(1, $items->lastPage()) as $page)
                        @if ($page == $items->currentPage())
                            <span class="px-3 py-1.5 bg-blue-600 text-white border border-blue-600 rounded font-bold shadow-sm select-none">{{ $page }}</span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }})" class="px-3 py-1.5 bg-white text-gray-700 hover:bg-blue-50 border border-gray-300 rounded font-medium transition cursor-pointer">{{ $page }}</button>
                        @endif
                    @endforeach

                    {{-- Tombol Next --}}
                    @if ($items->hasMorePages())
                        <button type="button" wire:click="nextPage" class="px-3 py-1.5 bg-white text-gray-700 hover:bg-slate-100 border border-gray-300 rounded font-medium transition cursor-pointer">Next &rsaquo;</button>
                    @else
                        <span class="px-3 py-1.5 bg-gray-50 text-gray-400 border border-gray-300 rounded font-medium cursor-not-allowed select-none">Next &rsaquo;</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>

    {{-- Modal Hapus Kontrol Livewire Penuh --}}
    <div class="fixed inset-0 bg-slate-900/60 {{ $modalTerbuka ? 'flex' : 'hidden' }} items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white p-6 rounded-xl max-w-md w-full shadow-xl border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2"><span>⚠️</span> Hapus barang?</h3>
            <p class="text-gray-600 text-sm mt-3 leading-relaxed">Data <span class="font-bold text-gray-900">{{ $namaBarangTarget }}</span> akan dihapus secara permanen dari sistem. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" wire:click="tutupModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200">Batal</button>
                <button type="button" wire:click="hapusData" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700">Ya, Hapus</button>
            </div>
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