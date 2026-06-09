@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
        <h2 class="text-xl font-bold text-gray-800">
            {{ isset($category) ? 'Edit Kelompok Kategori' : 'Tambah Kategori Baru' }}
        </h2>
        <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:text-blue-600 font-semibold">&larr; Kembali</a>
    </div>

    <form action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}" method="POST" class="space-y-4">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kategori *</label>
            <input type="text" name="nama_kategori" value="{{ $category->nama_kategori ?? old('nama_kategori') }}" required placeholder="Contoh: Nugget, Sosis" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Kategori (Opsional)</label>
            <textarea name="deskripsi" rows="3" placeholder="Tulis keterangan kelompok..." class="w-full border border-gray-300 rounded-lg p-2.5 text-sm bg-white outline-none focus:ring-2 focus:ring-blue-500">{{ $category->deskripsi ?? old('deskripsi') }}</textarea>
        </div>

        <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100">
            <a href="{{ route('categories.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg text-sm hover:bg-gray-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm hover:bg-blue-700">
                {{ isset($category) ? 'Update Kategori' : 'Simpan Kategori' }}
            </button>
        </div>
    </form>
</div>
@endsection