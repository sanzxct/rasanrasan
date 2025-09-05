<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ShareLinkController extends Controller
{
    public function index()
    {
        $username = Auth::user()->username; // pastikan field username ada di users table
        $shareUrl = url("/send/{$username}");

        return view('share-link', compact('shareUrl'));
    }
}
