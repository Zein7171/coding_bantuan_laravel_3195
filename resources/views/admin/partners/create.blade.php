@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto w-full bg-white p-8 rounded-3xl shadow-xl">
    <h2 class="text-2xl font-bold mb-6">Tambah Partner Baru</h2>

    <form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Partner</label>
            <input type="text" name="name" required class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:border-blue-500">
            @error('name') <span class="text-red-500 text-sm mt-1 font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Logo Partner (Maks. 2MB)</label>
            <input type="file" name="logo_url" accept="image/*" required class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none">
            @error('logo_url') <span class="text-red-500 text-sm mt-1 font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700">Simpan</button>
            <a href="{{ route('partners.index') }}" class="text-gray-600 hover:text-gray-900 font-bold">Batal</a>
        </div>
    </form>
</div>
@endsection