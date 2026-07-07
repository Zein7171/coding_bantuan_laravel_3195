@extends('layouts.app') {{-- Mengambil kerangka utama --}} [cite: 39]

@section('content') {{-- Mengisi bagian konten --}} [cite: 40]
<div class="bg-white p-8 rounded-2xl shadow-xl text-center max-w-sm w-full border border-slate-200">
    <div class="w-20 h-20 bg-indigo-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
        GS
    </div>
    <h1 class="text-xl font-bold text-slate-800">Gilang Satya Kadarma</h1>
    <p class="text-slate-500 mb-6">Mahasiswa Sistem Informasi</p>
    <a href="{{ route('katalog') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
        Ke Katalog
    </a>
</div>
@endsection