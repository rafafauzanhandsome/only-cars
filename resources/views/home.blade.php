@extends('layouts.main')

@section('title', 'Welcome to Baherindo')

@section('body-class', 'bg-gradient-to-br from-blue-500 to-blue-100')

@section('content')
<div class="flex items-center justify-center relative overflow-hidden min-h-screen">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('aset/bg-mobil.jpg') }}" alt="Mobil" 
             class="w-full h-full object-cover opacity-20">
    </div>

    <!-- Overlay Content -->
    <div class="relative z-10 text-center p-6">
        <h1 class="text-4xl md:text-6xl font-bold text-blue-900 drop-shadow-lg">
            Selamat Datang di Onlycars 
        </h1>
        <p class="mt-4 text-lg md:text-xl text-blue-800 max-w-xl mx-auto">
            Temukan koleksi mobil impian Anda dengan harga terbaik dan kualitas terjamin.
        </p>
        <a href="{{ url('/mobil') }}" 
           class="mt-8 inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-700 transition duration-300">
            Lihat Koleksi
        </a>
    </div>
</div>
@endsection
