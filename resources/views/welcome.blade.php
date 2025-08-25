@extends('layouts.main')

@section('title', 'Welcome to Baherindo')

@section('content')
    <div class="flex justify-end mb-1">
        <a href="{{ route('mobil.create') }}" 
            class="px-4 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600">
            + Tambah Mobil
        </a>
    </div>

 <h2 class="text-3xl font-bold text-center mt-8 text-blue-600"> Pejualan Mobil</h2>
    <p class="text-center text-gray-500 mt-2">Temukan mobil impian anda, dengan harga yang pas dan kualitas yang sesuai</p>


<div style="p-30px; max-width: 800px; margin: auto; text-align: center;">
  
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 mt-10">
        @foreach($mobil as $m)
            <div class="bg-white shadow-xl rounded-2xl p-4 border border-gray-200">
                 <a href="{{ route('mobil.show', $m->id) }}" class="block mb-4">
                <img src="{{ asset('storage/'.$m->gambar_mobil) }}" alt="" class="w-130 h-40 object-cover">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $m['nama_mobil'] }}</h2>
                <p class="text-gray-600"><span class="font-medium">Harga:</span> Rp{{ $m['harga_mobil'] }}</p>
                <p class="text-gray-600"><span class="font-medium">Tahun:</span> {{ $m['tahun_mobil'] }}</p>
                <p class="text-gray-600"><span class="font-medium">Kilometer:</span> {{ $m['km_mobil'] }} km</p>
                </a>
            </div>
        @endforeach
</div>

</div>

@endsection
