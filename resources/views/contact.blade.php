@extends('layouts.main')

@section('title', 'Hubungi Kami')

@section('content')
<!-- Hero Section -->
<section class="text-black py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl text-black-100 max-w-2xl mx-auto">
            Kami siap membantu Anda. Hubungi tim kami untuk informasi lebih lanjut
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Contact Form Section -->
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h2>
            
            <form action="/contact" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" id="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>

                <div>
                    <label for="telepon" class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
                    <input type="tel" name="telepon" id="telepon" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label for="subjek" class="block text-gray-700 font-medium mb-2">Subjek</label>
                    <select name="subjek" id="subjek" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Pilih Subjek</option>
                        <option value="informasi">Informasi Produk</option>
                        <option value="test-drive">Test Drive</option>
                        <option value="servis">Servis & Perawatan</option>
                        <option value="keluhan">Keluhan</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div>
                    <label for="pesan" class="block text-gray-700 font-medium mb-2">Pesan</label>
                    <textarea name="pesan" id="pesan" rows="5" required 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">
                    Kirim Pesan
                </button>
            </form>
        </div>

    </div>
</section>

@endsection