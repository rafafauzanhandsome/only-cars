@extends('layouts.main')

@section('title', 'Edit Event')

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Event</h2>

        <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Judul Event</label>
                <input type="text" name="title" id="title" 
                       value="{{ old('title', $event->title) }}"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

           {{-- Tanggal --}}
            <div class="mb-4">
                <label for="date" class="block text-gray-700 font-semibold mb-2">Tanggal Event</label>
                <input type="date" name="date" id="date" 
                value="{{ old('date', $event->date) }}"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
    

            {{-- Waktu --}}
            <div class="mb-4">
                <label for="time" class="block text-gray-700 font-semibold mb-2">Waktu Event</label>
                <input type="time" name="time" id="time" 
                value="{{ old('time', $event->time) }}"
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Lokasi --}}
            <div class="mb-4">
                <label for="location" class="block text-gray-700 font-semibold mb-2">Lokasi Event</label>
                <input type="text" name="location" id="location" 
                       value="{{ old('location', $event->location) }}"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('description', $event->description) }}</textarea>
            </div>

            {{-- Cover --}}
            <div class="mb-6">
                <label for="cover_image" class="block text-gray-700 font-semibold mb-2">Cover Event</label>
                @if($event->cover_image)
                    <img src="{{ asset('storage/' . $event->cover_image) }}" 
                         alt="cover" class="w-40 mb-3 rounded shadow">
                @endif
                <input type="file" name="cover_image" id="cover_image"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <small class="text-gray-500">Kosongkan jika tidak ingin mengganti cover</small>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between">
               <a href="{{ route('events.index') }}" 
                    class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">⬅️ Batal</a>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
