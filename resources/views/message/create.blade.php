@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-10">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">Kirim Pesan Anonim ke {{ $user->name }}</h2>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form -->
    <form action="{{ route('message.store', $user->username) }}" method="POST" class="space-y-4">
        @csrf

        <textarea name="content" rows="5" placeholder="Tulis pesanmu di sini..."
            class="w-full px-4 py-3 border rounded-lg focus:ring focus:ring-indigo-200 focus:border-indigo-500"
            required></textarea>

        <button type="submit"
            class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection
