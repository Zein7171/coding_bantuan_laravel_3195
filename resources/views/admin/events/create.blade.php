@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-5 p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Tambah Event Baru</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label class="block mb-1 font-medium">ID Kategori</label>
            <input type="number" name="category_id" class="w-full border p-2 rounded" value="1" required>
            <span class="text-xs text-gray-500">Isi dengan angka 1 atau ID kategori yang ada di databasemu.</span>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul Event</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border p-2 rounded"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block mb-1 font-medium">Tanggal</label>
                <input type="date" name="date" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1 font-medium">Lokasi</label>
                <input type="text" name="location" class="w-full border p-2 rounded" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block mb-1 font-medium">Harga Tiket</label>
                <input type="number" name="price" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1 font-medium">Stok Tiket</label>
                <input type="number" name="stock" class="w-full border p-2 rounded" required>
            </div>
        </div>

        <div class="mb-6">
            <label class="block mb-1 font-medium">Poster Event (Opsional)</label>
            <input type="file" name="poster" accept="image/*" class="w-full border p-2 rounded">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Simpan Event</button>
    </form>
</div>
@endsection