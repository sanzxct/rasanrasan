@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen">

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white py-20">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold">
                Selamat Datang, {{ Auth::user()->name }} 🎉
            </h1>
            <p class="mt-4 text-lg md:text-xl">
                Ini adalah dashboard <span class="font-semibold">Rasan Rasan</span> kamu
            </p>
            <div class="mt-6 flex justify-center space-x-4">
                <a href="{{ route('message.index') }}"
                    class="px-6 py-3 bg-white text-indigo-600 rounded-lg font-medium shadow hover:bg-gray-200 flex items-center space-x-2">
                    <!-- Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v12l-4-4H4a2 2 0 01-2-2V5z" />
                    </svg>
                    <span>Lihat Pesan</span>
                </a>
                <a href="{{ route('share.link') }}"
                    class="px-6 py-3 bg-indigo-800 rounded-lg font-medium shadow hover:bg-indigo-900 flex items-center space-x-2">
                    <!-- Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.414 2.586a2 2 0 010 2.828l-9.9 9.9a1 1 0 01-.465.263l-4.243 1.06a1 1 0 01-1.213-1.213l1.06-4.243a1 1 0 01.263-.465l9.9-9.9a2 2 0 012.828 0z" />
                    </svg>
                    <span>Kirim Pesan</span>
                </a>


            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">

            <!-- Kotak Pesan -->
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v12l-4-4H4a2 2 0 01-2-2V5z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Kotak Pesan</h3>
                <p class="text-gray-600">Semua pesan masuk yang dikirim ke akunmu.</p>
                <a href="{{ route('message.index') }}" class="mt-4 inline-block text-indigo-600 hover:underline">Buka Pesan</a>
            </div>

            <!-- Profil -->
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 12a5 5 0 100-10 5 5 0 000 10zm-7 7a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Profil</h3>
                <p class="text-gray-600">Update data akunmu agar lebih personal.</p>
                <a href="{{ route('profile.edit') }}" class="mt-4 inline-block text-indigo-600 hover:underline">Edit Profil</a>
            </div>

            <!-- Pengaturan -->
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11.983 1.447a1 1 0 00-1.966 0l-.196 1.572a8.034 8.034 0 00-1.292.516L6.708 2.68a1 1 0 00-1.414 1.415l.855 1.821a8.06 8.06 0 00-.516 1.292L4.06 7.66a1 1 0 000 1.966l1.572.196c.135.452.312.884.516 1.292l-1.821.855a1 1 0 001.415 1.414l1.821-.855c.408.204.84.38 1.292.516l.196 1.572a1 1 0 001.966 0l.196-1.572c.452-.135.884-.312 1.292-.516l1.821.855a1 1 0 001.414-1.414l-.855-1.821c.204-.408.38-.84.516-1.292l1.572-.196a1 1 0 000-1.966l-1.572-.196a8.034 8.034 0 00-.516-1.292l.855-1.821a1 1 0 00-1.414-1.415l-1.821.855a8.034 8.034 0 00-1.292-.516l-.196-1.572z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Pengaturan</h3>
                <p class="text-gray-600">Atur preferensi dan keamanan akunmu.</p>
            </div>

        </div>
    </section>

    <!-- Statistik Section -->
    <section class="py-16 bg-gray-100">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">
            <div class="p-6 bg-white rounded-xl shadow">
                <h4 class="text-2xl font-bold text-indigo-600">120+</h4>
                <p class="mt-2 text-gray-600">Pesan Diterima</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow">
                <h4 class="text-2xl font-bold text-indigo-600">30+</h4>
                <p class="mt-2 text-gray-600">Pesan Terkirim</p>
            </div>
            <div class="p-6 bg-white rounded-xl shadow">
                <h4 class="text-2xl font-bold text-indigo-600">5</h4>
                <p class="mt-2 text-gray-600">Hari Aktif</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-100 text-center">
        <h2 class="text-3xl font-extrabold mb-4">Bagikan Link Rasan Rasan Kamu</h2>
        <p class="text-gray-600 mb-6">Salin dan bagikan link unik di bawah ini ke teman-temanmu.</p>
        <div class="flex justify-center space-x-2 max-w-lg mx-auto">
            <input type="text" value="{{ url('/send/' . Auth::user()->username) }}" readonly
                class="w-full px-4 py-3 rounded-lg shadow text-gray-800 focus:outline-none">
            <button onclick="navigator.clipboard.writeText('{{ url('/send/' . Auth::user()->username) }}')"
                class="px-4 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                📋 Salin
            </button>
        </div>
    </section>


</div>
@endsection