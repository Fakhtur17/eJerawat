<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
{
    // Ambil semua data kontak
    $contacts = DB::table('contacts')->orderBy('created_at', 'desc')->get();

    // arahkan ke folder dashboard/contact/index.blade.php
    return view('dashboard.contact.index', compact('contacts'));
}


    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'no_hp' => 'required|string|max:20',
            'pesan' => 'required|string',
        ]);

        // Simpan ke tabel contacts
        DB::insert("
            INSERT INTO contacts (nama, email, no_hp, pesan, created_at, updated_at) 
            VALUES (?, ?, ?, ?, NOW(), NOW())
        ", [
            $request->nama,
            $request->email,
            $request->no_hp,
            $request->pesan,
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}
