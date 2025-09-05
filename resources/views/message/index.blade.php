@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h2 class="text-2xl font-bold text-indigo-600 mb-6">Pesan Anonim Anda</h2>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Daftar Pesan -->
    @forelse($messages as $message)
        <div class="bg-white shadow rounded-lg p-4 mb-4">
            <p class="text-gray-800">{{ $message->content }}</p>
            <p class="text-xs text-gray-500 mt-2">
                Dikirim pada {{ $message->created_at->format('d M Y H:i') }}
            </p>
            <form action="{{ route('message.destroy', $message->id) }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="text-red-600 text-sm hover:underline">Hapus</button>
            </form>
        </div>
    @empty
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-600 p-4 rounded-lg">
            Belum ada pesan masuk.
        </div>
    @endforelse
</div>
@endsection
