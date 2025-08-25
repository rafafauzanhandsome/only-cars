@extends('layouts.main')

@section('title', 'Welcome to Baherindo')

@section('content')
<div class="max-w-2xl mx-auto text-center p-4">

    <div class="grid mt-10">
        <div class="bg-white rounded-2xl p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                {{ $mobil['nama_mobil'] }}
            </h2>

            <img src="{{ asset('storage/'.$mobil->gambar_mobil) }}" 
                 alt="{{ $mobil['nama_mobil'] }}" 
                 class="w-full h-100 object-cover rounded-lg mb-6">

            <p class="text-gray-600">
                <span class="font-medium">Harga: </span>{{ $mobil['harga_mobil'] }}
            </p>
            <p class="text-gray-600">
                <span class="font-medium">Tahun: </span>{{ $mobil['tahun_mobil'] }}
            </p>
            <p class="text-gray-600">
                <span class="font-medium">Kilometer: </span>{{ $mobil['km_mobil'] }} km
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
                <a href="https://wa.me/6281234567890"
                   target="_blank"
                   class="inline-flex items-center justify-center px-5 py-3 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 transition duration-300">
                    💬 WhatsApp
                </a>

                <form action="{{ route('mobil.destroy', $mobil->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition duration-300">
                        Hapus
                    </button>
                </form> 

                <a href="{{ route('mobil.edit', $mobil->id) }}" 
                   class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition duration-300">
                    Edit
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
