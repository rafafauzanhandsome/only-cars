@extends('layouts.main')


@section('content')
<div class="max-w-xl mx-auto mt-3 bg-white p-10 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Mobil</h2>
    <form action="{{ route ('mobil.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="nama_produk" class="block text-gray-700 font-semibold mb-2">Nama mobil</label>
            <input type="text" name="nama_mobil" id="nama_mobil" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label for="tahun_produk" class="block text-gray-700 font-semibold mb-2">Harga mobil</label>
            <input type="number" name="harga_mobil" id="harga_mobil" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label for="harga_produk" class="block text-gray-700 font-semibold mb-2">Km mobil</label>
            <input type="number" name="km_mobil" id="km_mobil" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label for="kilometer_mobil" class="block text-gray-700 font-semibold mb-2">tahun mobil</label>
            <input type="number" name="tahun_mobil" id="tahun_mobil" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

         <div class="mb-6">
            <label for="kilometer_mobil" class="block text-gray-700 font-semibold mb-2">gambar mobil</label>
            <input type="file" name="gambar_mobil" id="gambar_mobil" accept=".jpeg,.jpg,.png" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
            Simpan Produk
        </button>
    </form>
</div>
@endsection
