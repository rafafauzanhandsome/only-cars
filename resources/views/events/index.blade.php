@extends('layouts.main')

@section('title', 'Daftar Event')

@section('content')

<div class="flex justify-end mb-1">
    <a href="{{ route('events.create') }}" 
       class="px-4 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600">
        + Tambah Event
    </a>
</div>
<!-- Hero Section -->
<div class="relative text-black py-16">
    <div class="container mx-auto px-7 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Event & Showroom Mobil</h1>
        <p class="text-xl text-black-100 max-w-1xl mx-auto">
            Temukan event otomotif terbaru, test drive, dan promo spesial dari berbagai brand ternama
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">

    <!-- Upcoming Events Highlight -->

    <!-- All Events Section -->
    <div id="all-events" class="mb-12">
           <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Semua event</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('storage/' . $event->cover_image) }}" 
                         alt="{{ $event->title }}"
                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    
                    <!-- Status Badge -->
                    <div class="absolute top-4 left-4">
                        @if($event->date >= now()->format('Y-m-d'))
                        <span class="bg-zinc-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            passed event
                        </span>
                        @else
                        <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Past Event
                        </span>
                        @endif
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">{{ $event->title }}</h3>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="far fa-calendar-alt text-blue-500 mr-2"></i>
                        {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                        <span class="line-clamp-1">{{ $event->location }}</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-blue-600">
                            {{ $event->price ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'event telah berlalu' }}
                        </span>
                        <a href="{{ route('events.show', $event->id) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-8 text-center text-white">
        <h2 class="text-3xl font-bold mb-4">Tidak Menemukan Event yang Cocok?</h2>
        <p class="text-blue-100 mb-6 text-lg max-w-2xl mx-auto">
            Hubungi kami untuk mendapatkan update event terbaru dan event spesial langsung ke email Anda
        </p>
        <div class="max-w-md mx-auto text-white flex gap-4">
            <input type="email" placeholder="Email Anda" class="flex-1 px-4 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
             <a href="{{ url('/contact') }}" 
                class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                Hubungi Kami
            </a>
        </div>
    </div>
</div>

<style>
.line-clamp-1 {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
}
.line-clamp-2 {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}
</style>
@endsection