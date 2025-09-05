@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-lg text-center">
        <h2 class="text-2xl font-bold mb-4">Bagikan Link Pesanmu</h2>
        <p class="text-gray-600 mb-6">Salin link unikmu lalu bagikan ke teman agar mereka bisa mengirimkan pesan anonim.</p>

        <div class="flex items-center border rounded-lg overflow-hidden shadow">
            <input type="text" id="shareLink" value="{{ url('/send/' . Auth::user()->username) }}" readonly 
                class="w-full px-4 py-2 focus:outline-none bg-gray-100 text-gray-700" />
            <button onclick="copyLink()" 
                class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 transition">
                Salin
            </button>
        </div>

        <p id="copyMsg" class="text-green-600 mt-3 hidden">✅ Link berhasil disalin!</p>
    </div>
</div>

<script>
function copyLink() {
    let copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy");
    document.getElementById("copyMsg").classList.remove("hidden");
}
</script>
@endsection
