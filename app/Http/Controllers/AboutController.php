<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function tim()
    {
        return view('tentang.tim');
    }

    public function kontak()
    {
        return view('tentang.kontak');
    }

    public function sendKontak(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        return redirect()
            ->route('tentang.kontak')
            ->with('success', 'Terima kasih! Pesan Anda telah diterima.');
    }

    public function privasi()
    {
        return view('tentang.privasi');
    }

    public function apiDocs()
    {
        return view('tentang.api-docs');
    }
}
