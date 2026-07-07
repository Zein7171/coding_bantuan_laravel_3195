@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto w-full bg-white p-8 rounded-3xl shadow-xl">
    <h2 class="text-2xl font-bold mb-6">Edit Kategori</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:border-blue-500">
            @error('name')
                <span class="text-red-500 text-sm mt-1 font-bold">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex items-center gap-4 mt-6">
            <button type="submit" class="bg-amber-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-amber-700">Update</button>
            <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-gray-900 font-bold">Batal</a>
        </div>
    </form>
</div>
@endsection