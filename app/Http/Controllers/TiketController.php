<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    // Menampilkan daftar tiket
    public function index()
    {
        if (Auth::user()->role == 'it') {
            // Jika user adalah tim IT, tampilkan semua tiket diurutkan dari yang paling lama
            $tikets = Tiket::orderBy('created_at', 'asc')->get();
        } else {
            // Jika user adalah karyawan, hanya tampilkan tiket miliknya
            $tikets = Tiket::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        }
        return view('tiket.index', compact('tikets'));
    }

    // Menampilkan form untuk membuat tiket baru
    public function create()
    {
        return view('tiket.create');
    }

    // Menyimpan tiket baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        Tiket::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dibuat!');
    }
    
    // Menampilkan detail satu tiket
    public function show(Tiket $tiket)
    {
        // Pastikan karyawan hanya bisa melihat tiketnya sendiri, kecuali tim IT
        if (Auth::user()->role != 'it' && $tiket->user_id != Auth::id()) {
            abort(403);
        }
        return view('tiket.show', compact('tiket'));
    }

    // Mengupdate status tiket (hanya untuk tim IT)
    public function update(Request $request, Tiket $tiket)
    {
        // Hanya tim IT yang bisa update
        if (Auth::user()->role != 'it') {
            abort(403);
        }

        $request->validate(['status' => 'required|in:Baru,Dikerjakan,Selesai']);

        $tiket->update(['status' => $request->status]);

        return redirect()->route('tiket.show', $tiket)->with('success', 'Status tiket berhasil diupdate.');
    }
}