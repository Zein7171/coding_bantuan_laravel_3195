@extends('layouts.app')

@section('content')
    <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-12">
        <div class="flex-1 space-y-8">
            <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">#1 Event Platform</span>
            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                Temukan & Pesan <span class="text-indigo-600">Tiket Event</span> Impianmu.
            </h1>
            <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
                Dari konser musik hingga workshop teknologi, semua ada di genggamanmu.
            </p>
        </div>
        <div class="flex-1 relative">
            <img src="{{ asset('assets/concert.png') }}" class="rounded-[2rem] shadow-2xl relative z-10 w-full object-cover aspect-[4/5]">
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-4">
        <h3 class="text-sm font-black mb-4 text-slate-400 uppercase tracking-widest">Kategori Event Tersedia</h3>
        <div class="flex flex-wrap gap-3">
            @forelse($categories as $category)
                <span class="px-5 py-2 bg-white text-indigo-700 border border-indigo-100 rounded-xl font-bold shadow-sm hover:bg-indigo-50 hover:border-indigo-300 transition cursor-pointer">
                    {{ $category->name }}
                </span>
            @empty
                <span class="text-slate-400 text-sm font-bold italic">Belum ada data kategori di database.</span>
            @endforelse
        </div>
    </section>

    <section id="events" class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-extrabold mb-12">Event Terdekat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse($events as $event)
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="aspect-[3/4] overflow-hidden">
                    <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) ? asset('storage/' . $event->poster_path) : 'https://placehold.co/200x600' }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">{{ $event->title }}</h3>
                    <div class="flex justify-between items-center pt-4 border-t">
                        <span class="text-2xl font-black text-indigo-600">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                        
                        <a href="{{ route('events.show', $event->id) }}" class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition">Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <p class="text-slate-500 font-bold italic">Belum ada event yang tersedia saat ini.</p>
            </div>
            @endforelse

        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16 border-t border-slate-100 mt-8 mb-12">
        <h2 class="text-2xl font-extrabold mb-10 text-center text-slate-800">Didukung Penuh Oleh Partner Terbaik</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 items-center justify-items-center">
            @forelse($partners as $partner)
                <div class="flex flex-col items-center group">
                    <div class="w-24 h-24 mb-4 flex items-center justify-center p-4 bg-white rounded-2xl shadow-sm border border-slate-100 group-hover:shadow-md hover:-translate-y-1 transition duration-300">
                        @if($partner->logo_url)
                            <img src="{{ asset('storage/' . $partner->logo_url) }}" alt="Logo {{ $partner->name }}" class="w-full h-full object-contain grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition duration-300">
                        @else
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest text-center">No Logo</span>
                        @endif
                    </div>
                    <span class="font-bold text-slate-600 text-sm text-center">{{ $partner->name }}</span>
                </div>
            @empty
                <div class="col-span-full text-slate-400 font-bold italic text-center py-8">Belum ada partner yang terdaftar di database.</div>
            @endforelse
        </div>
    </section>
@endsection