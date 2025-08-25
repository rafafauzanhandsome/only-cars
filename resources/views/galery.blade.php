@extends('layouts.main')

@section('title', 'Galeri Mobil')

@section('content')

<div class="flex justify-end mb-1">
    <a href="{{ route('galery.create') }}" 
       class="px-4 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600">
        + Tambah galery
    </a>
</div>

<div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-center mt-8 text-blue-600"> Galeri Mobil</h2>
    <p class="text-center text-gray-500 mt-2">Koleksi mobil terbaik yang bisa kamu lihat lebih detail</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mt-10">
        @foreach($galery as $g)
            <a href="{{ route('galery.show', $g->id) }}" class="group block">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100 transform transition duration-300 hover:-translate-y-2 hover:shadow-2xl">
                    
                    {{-- Gambar --}}
                    <div class="relative">
                        <img src="{{ asset('storage/'.$g->gambar_mobil) }}" 
                             alt="{{ $g->nama_mobil }}" 
                             class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">

                        {{-- Overlay gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                        
                        {{-- Nama muncul di hover --}}
                        <h3 class="absolute bottom-3 left-3 text-white text-lg font-semibold opacity-0 group-hover:opacity-100 transition duration-500">
                            {{ $g->nama_mobil }}
                        </h3>
                    </div>

                    {{-- Nama selalu tampil juga di bawah --}}
                    <div class="p-4 text-center">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $g->nama_mobil }}</h3>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
