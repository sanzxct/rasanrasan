<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RasanRasan</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-2 text-2xl font-bold text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M9 21V9m6 12V9" />
                </svg>
                <span>RasanRasan</span>
            </a>
            <div class="flex space-x-6 items-center">
                <a href="#fitur" class="hover:text-indigo-600">Fitur</a>
                <a href="#tentang" class="hover:text-indigo-600">Tentang</a>
                <a href="#kontak" class="hover:text-indigo-600">Kontak</a>
                <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center">
        <div class="max-w-3xl mx-auto px-6">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">Diomongke Wae, Ojo Dipendem</h1>
            <p class="text-lg mb-8">Platform anonim tempatmu bisa menyampaikan isi hati tanpa takut dihakimi.  
                RasanRasan hadir untuk mendengar dan menyimpan rahasia dengan aman.</p>
            <a href="{{ route('register') }}" class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow hover:bg-gray-100 transition">Mulai Sekarang</a>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-12">Fitur Unggulan</h2>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 14h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8s-9-3.582-9-8 4.03-8 9-8 9 3.582 9 8z" />
                    </svg>
                    <h3 class="text-xl font-bold mb-2">Anonim Sepenuhnya</h3>
                    <p class="text-gray-600">Kirim pesan tanpa identitas, tetap rahasia, dan aman.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-indigo-600 mb-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-2-7a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z" clip-rule="evenodd" />
                    </svg>
                    <h3 class="text-xl font-bold mb-2">Dashboard Personal</h3>
                    <p class="text-gray-600">Pantau pesan masuk dan kelola dengan mudah.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.104.896-2 2-2s2 .896 2 2-.896 2-2 2-2-.896-2-2zm0 0V6m0 5v7" />
                    </svg>
                    <h3 class="text-xl font-bold mb-2">Gratis & Mudah</h3>
                    <p class="text-gray-600">Daftar cepat, gunakan tanpa ribet, tanpa biaya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6">Tentang RasanRasan</h2>
            <p class="text-lg text-gray-600">RasanRasan dibuat untuk menjadi ruang aman dalam berbagi pikiran, kritik, 
            maupun curahan hati. Dengan sistem anonim, semua orang bisa merasa bebas berbicara 
            tanpa harus takut akan identitasnya terungkap.</p>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-20 bg-gray-50">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6">Kontak Kami</h2>
            <p class="mb-6 text-gray-600">Ada saran atau pertanyaan? Hubungi kami melalui email di bawah ini.</p>
            <a href="mailto:support@rasanrasan.com" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                support@rasanrasan.com
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-6 text-center text-gray-500 border-t">
        <p>&copy; {{ date('Y') }} RasanRasan. Semua hak cipta dilindungi.</p>
    </footer>

</body>
</html>
