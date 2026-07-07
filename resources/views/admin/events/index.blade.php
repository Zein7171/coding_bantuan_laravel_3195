@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-5 p-6 bg-white rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Manajemen Event</h2>
        <a href="{{ route('admin.events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Event</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full mt-4 border-collapse border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Poster</th>
                <th class="border p-2">Judul</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td class="border p-2 text-center">
                    <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) ? asset('storage/' . $event->poster_path) : 'https://placehold.co/16x20' }}" class="w-16 h-20 rounded-xl object-cover shadow-sm mx-auto">
                </td>
                <td class="border p-2">{{ $event->title }}</td>
                <td class="border p-2">Rp {{ number_format($event->price, 0, ',', '.') }}</td>
                <td class="border p-2">{{ $event->stock }}</td>
                <td class="border p-2 text-center">
                    <a href="{{ route('admin.events.edit', $event->id) }}" class="text-yellow-600 mr-2">Edit</a>
                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="text-red-600" onclick="return confirm('Hapus event ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="border p-4 text-center text-gray-500 italic">Belum ada data event. Silakan tambah baru.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection