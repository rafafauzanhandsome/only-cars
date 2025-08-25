<!-- resources/views/components/footer.blade.php -->
<footer class="bg-gradient-to-r from-blue-600 via-blue-500 to-blue-400 text-white py-8 mt-10 shadow-inner">
    <div class="container mx-auto text-center px-4">
        <!-- Brand / Nama -->
        <h2 class="text-xl font-bold mb-2">Baherindo Motor</h2>
        
        <!-- Deskripsi Singkat -->
        <p class="text-sm opacity-90 max-w-md mx-auto">
            Menyediakan berbagai pilihan mobil berkualitas dengan harga terbaik.
            Kepuasan pelanggan adalah prioritas kami.
        </p>

        <!-- Sosial Media -->
        <div class="flex justify-center space-x-6 mt-4">
            <a href="#" class="hover:text-yellow-300 transition duration-300">
                <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="#" class="hover:text-yellow-300 transition duration-300">
                <i class="fab fa-instagram"></i> Instagram
            </a>
            <a href="#" class="hover:text-yellow-300 transition duration-300">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>

        <!-- Garis -->
        <div class="border-t border-white border-opacity-30 pt-4 text-xs opacity-80">
            &copy; {{ date('Y') }} Only cars. All rights reserved.
        </div>
    </div>
</footer>
