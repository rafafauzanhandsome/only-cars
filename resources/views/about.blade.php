@extends('layouts.main')

@section('title', 'Tentang Kami')

@section('content')

<!-- About Content Section -->
<div class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Why Choose Us Section -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                    <i class="fas fa-star text-yellow-400 text-2xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                    Mengapa Memilih {{ $kami['nama'] }}?
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    {{ $kami['kenapa baherindo'] }}
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <div class="text-center p-8 rounded-xl bg-gradient-to-b from-blue-50 to-white hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-award text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Kualitas Terjamin</h3>
                    <p class="text-gray-600">Produk berkualitas tinggi dengan standar internasional dan garansi resmi</p>
                </div>

                <div class="text-center p-8 rounded-xl bg-gradient-to-b from-blue-50 to-white hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-headset text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Layanan 24/7</h3>
                    <p class="text-gray-600">Tim profesional siap membantu Anda kapan saja dengan layanan terbaik</p>
                </div>

                <div class="text-center p-8 rounded-xl bg-gradient-to-b from-blue-50 to-white hover:shadow-xl transition-shadow">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-tools text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">After Sales</h3>
                    <p class="text-gray-600">Dukungan purna jual lengkap dengan teknisi berpengalaman dan bersertifikat</p>
                </div>
            </div>
        </div>

        <!-- Contact Info Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-8 md:p-12 text-white">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-6">Hubungi Kami</h2>
                    <p class="text-blue-100 mb-8 text-lg">
                        Siap melayani kebutuhan otomotif Anda dengan solusi terbaik dan profesional
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Alamat</p>
                                <p class="text-blue-100">{{ $kami['alamat'] }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Telepon</p>
                                <p class="text-blue-100">{{ $kami['telepon'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="inline-block bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                        <h3 class="text-xl font-semibold mb-4">Butuh Bantuan?</h3>
                        <p class="text-blue-100 mb-6">Tim kami siap membantu Anda kapan saja</p>
                        <a href="/contact" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-blue-50 transition">
                            Kontak Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="mt-16 grid md:grid-cols-4 gap-6 text-center">
            <div class="p-6">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">500+</div>
                <p class="text-gray-600">Pelanggan Setia</p>
            </div>
            <div class="p-6">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">10+</div>
                <p class="text-gray-600">Tahun Pengalaman</p>
            </div>
            <div class="p-6">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">100%</div>
                <p class="text-gray-600">Kepuasan Pelanggan</p>
            </div>
            <div class="p-6">
                <div class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">24/7</div>
                <p class="text-gray-600">Layanan Support</p>
            </div>
        </div>
    </div>
</div>


<style>
    .hover\:shadow-xl {
        transition: box-shadow 0.3s ease;
    }
    .hover\:shadow-xl:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endsection    
