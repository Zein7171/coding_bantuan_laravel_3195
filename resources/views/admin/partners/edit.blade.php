@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto w-full bg-white p-8 rounded-3xl shadow-xl">
    <h2 class="text-2xl font-bold mb-6">Edit Partner</h2>

    <form action="{{ route('partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Partner</label>
            <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:border-blue-500">
            @error('name') <span class="text-red-500 text-sm mt-1 font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Logo Saat Ini</label>
            @if($partner->logo_url)
                <img src="{{ asset('storage/' . $partner->logo_url) }}" alt="Logo" class="h-20 w-auto mb-3 border rounded">
            @endif
            
            <label class="block text-gray-700 font-bold mb-2">Ganti Logo (Opsional)</label>
            <input type="file" name="logo_url" accept="image/*" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none">
            <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti logo.</p>
            @error('logo_url') <span class="text-red-500 text-sm mt-1 font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-amber-700">Update</button>
            <a href="{{ route('partners.index') }}" class="text-gray-600 hover:text-gray-900 font-bold">Batal</a>
        </div>
    </form>
</div>
@endsection