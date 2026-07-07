@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto w-full bg-white p-8 rounded-3xl shadow-xl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Manajemen Kategori</h2>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700">+ Tambah Kategori</a>
    </div>

    <form action="{{ route('categories.index') }}" method="GET" class="mb-6 flex gap-2">
        <input type="text" name="search" placeholder="Cari nama kategori..." value="{{ request('search') }}" class="border border-gray-300 rounded-lg px-4 py-2 w-full max-w-sm">
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-900 font-bold">Cari</button>
        @if(request('search'))
            <a href="{{ route('categories.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 font-bold flex items-center">Reset</a>
        @endif
    </form>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Nama Kategori</th>
                <th class="p-4">Dibuat Pada</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4">{{ $item->id }}</td>
                    <td class="p-4">{{ $item->name }}</td>
                    <td class="p-4">{{ $item->created_at }}</td>
                    <td class="p-4 text-center">
                        <a href="{{ route('categories.edit', $item->id) }}" class="text-amber-600 font-bold px-2 hover:underline">Edit</a>
                        
                        <form action="{{ route('categories.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold px-2 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500 font-bold">Tidak ada data kategori ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection