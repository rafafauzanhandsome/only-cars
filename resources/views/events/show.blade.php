@extends('layouts.main')

@section('title', $event->title)

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-2xl mx-auto text-center">
        {{-- Judul --}}
        <h2 class="text-3xl font-bold text-gray-800 mb-6">{{ $event->title }}</h2>

        {{-- Gambar --}}
        @if($event->cover_image)
            <img src="{{ asset('storage/'.$event->cover_image) }}" 
                 alt="{{ $event->title }}" 
                 class="mx-auto rounded-lg shadow-md w-full max-h-96 object-cover mb-6 transform hover:scale-105 transition duration-500">
        @endif

        {{-- Detail Event --}}
        <div class="space-y-2 text-lg text-gray-700">
            <p><span class="font-semibold"> Lokasi:</span> {{ $event->location }}</p>
            <p><span class="font-semibold"> Tanggal:</span> {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</p>
            <p class="text-gray-600">{{ $event->description }}</p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-center space-x-4 mt-8">
            <a href="{{ route('events.edit',$event->id) }}" 
               class="px-5 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">✏️ Edit</a>
            
            <form action="{{ route('events.destroy',$event->id) }}" method="POST" 
                  onsubmit="return confirm('Hapus event ini?')">
                @csrf @method('DELETE')
                <button class="px-5 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">🗑️ Hapus</button>
            </form>
            
            <a href="{{ route('events.index') }}" 
               class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">⬅️ Kembali</a>
        </div>
    </div>
</div>
@endsection
