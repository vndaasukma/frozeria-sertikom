<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // Dashboard utama: hitung card, pencarian, dan filter
    public function index(Request $request)
    {
        // 1. Menghitung total semua varian barang
        $totalBarang = Item::count();

        // 2. Menghitung total kategori
        $totalKategori = Category::count();

        // 3. Menghitung barang yang jumlah_stok di bawah 20 tapi tidak kosong (Skenario Soal g)
        $stokMenipis = Item::where('jumlah_stok', '<', 20)->where('jumlah_stok', '>', 0)->count();

        // 4. Menghitung barang yang jumlah_stok bernilai 0 atau habis (Skenario Soal h)
        $stokHabis = Item::where('jumlah_stok', 0)->count();

        // Query dasar mengambil barang beserta data kategori
        $query = Item::with('category');

        // Logika Pencarian: Jika mengetik di search bar (Skenario Soal a)
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // Logika Filter Kategori: Jika memilih drop down kategori (Skenario Soal b)
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Mengambil data akhir dengan pagination 10 data per halaman
        $items = $query->paginate(10);
        $categories = Category::all();

        return view('dashboard', compact('items', 'categories', 'totalBarang', 'totalKategori', 'stokMenipis', 'stokHabis'));
    }

    // Menampilkan halaman detail spesifikasi barang (Skenario Soal e)
    public function show($id)
    {
        $item = Item::findOrFail($id);
        return view('items.show', compact('item'));
    }

    // Membuka form tambah barang baru (Skenario Soal c)
    public function create()
    {
        $categories = Category::all();
        return view('items.form', compact('categories'));
    }

    // Memproses penyimpanan barang baru ke database
    public function store(Request $request)
    {
        // MODIFIKASI: Konversi string "Rp. 35.000" menjadi angka bulat murni "35000" sebelum validasi
        $request->merge([
            'harga_jual' => preg_replace('/[^0-9]/', '', $request->harga_jual),
            'harga_beli' => preg_replace('/[^0-9]/', '', $request->harga_beli),
        ]);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'satuan' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0', // Validasi diubah ke integer agar klop
            'harga_beli' => 'required|integer|min:0', // Validasi diubah ke integer agar klop
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        // Logika upload foto_barang jika staf melampirkan gambar
        if ($request->hasFile('foto_barang')) {
            $data['foto_barang'] = $request->file('foto_barang')->store('items', 'public');
        }

        Item::create($data);
        return redirect()->route('dashboard')->with('success', 'Barang baru berhasil disimpan.');
    }

    // Membuka form edit barang (Skenario Soal f)
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();
        return view('items.form', compact('item', 'categories'));
    }

    // Memproses update data barang atau perubahan nilai stok
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        // MODIFIKASI: Konversi string "Rp. 35.000" menjadi angka bulat murni "35000" sebelum validasi
        $request->merge([
            'harga_jual' => preg_replace('/[^0-9]/', '', $request->harga_jual),
            'harga_beli' => preg_replace('/[^0-9]/', '', $request->harga_beli),
        ]);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'satuan' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga_jual' => 'required|integer|min:0', // Validasi diubah ke integer agar klop
            'harga_beli' => 'required|integer|min:0', // Validasi diubah ke integer agar klop
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        // Logika ganti foto: hapus foto lama dari server, lalu simpan yang baru
        if ($request->hasFile('foto_barang')) {
            if ($item->foto_barang) {
                Storage::disk('public')->delete($item->foto_barang);
            }
            $data['foto_barang'] = $request->file('foto_barang')->store('items', 'public');
        }

        $item->update($data);
        return redirect()->route('dashboard')->with('success', 'Data barang dan stok berhasil diperbarui.');
    }

    // Logika menghapus barang dari database dan tampilan (Skenario Soal d)
    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        // Hapus file fisik foto dari server local jika ada
        if ($item->foto_barang) {
            Storage::disk('public')->delete($item->foto_barang);
        }

        $item->delete();
        return redirect()->route('dashboard')->with('success', 'Barang sukses dihapus dari sistem.');
    }
}