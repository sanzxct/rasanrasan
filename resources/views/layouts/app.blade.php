<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'RasanRasan') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- 🔹 Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <!-- Logo / Nama -->
            <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">
                RasanRasan
            </a>

            <!-- Menu -->
            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600">Dashboard</a>
                    <a href="{{ route('message.index') }}" class="text-gray-700 hover:text-indigo-600">Pesan</a>
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-indigo-600">Profil</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- 🔹 Konten -->
    <main class="min-h-[80vh]">
        @yield('content')
    </main>

    <!-- 🔹 Footer -->
    <footer class="bg-white shadow-inner mt-10">
        <div class="max-w-6xl mx-auto px-4 py-4 text-center text-sm text-gray-600">
            © {{ date('Y') }} RasanRasan.
        </div>
    </footer>

</body>
</html>
