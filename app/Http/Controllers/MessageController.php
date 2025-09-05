<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // 🔹 Tampilkan semua pesan untuk user login
    public function index()
    {
        $messages = Message::where('user_id', Auth::id())
                           ->latest()
                           ->get();

        return view('message.index', compact('messages'));
    }

    // 🔹 Form kirim pesan anonim (public)
    public function create(User $user)
    {
        return view('message.create', compact('user'));
    }

    // 🔹 Simpan pesan anonim
    public function store(Request $request, User $user)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Message::create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        // ✅ Fix: redirect pakai username, bukan id
        return redirect()->route('message.create', $user->username)
                         ->with('success', 'Pesan berhasil dikirim!');
    }

    // 🔹 Hapus pesan (hanya owner)
    public function destroy(Message $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403); 
        }

        $message->delete();

        return redirect()->route('message.index')
                         ->with('success', 'Pesan berhasil dihapus!');
    }
}
