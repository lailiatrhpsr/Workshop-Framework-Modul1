<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalKategori = \App\Models\Kategori::count();
        $totalBuku = \App\Models\Buku::count();

        $kategori = \App\Models\Kategori::latest()->take(5)->get();
        $buku = \App\Models\Buku::with('kategori')->latest()->take(5)->get();

        return view('home', compact('totalKategori', 'totalBuku', 'kategori', 'buku'));
    }

    public function indexKategori() {
        $kategori = \App\Models\Kategori::all(); 
        return view('admin.kategori', compact('kategori'));
    }

    public function storeKategori(Request $request)
    {
        \App\Models\Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function indexBuku()
    {
        $buku = \App\Models\Buku::with('kategori')->get();
        $kategori = \App\Models\Kategori::all();

        return view('admin.buku', compact('buku', 'kategori'));
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:bukus,kode',
            'judul' => 'required',
            'pengarang' => 'required',
            'idkategori' => 'required'
        ]);

        \App\Models\Buku::create([
            'idkategori' => $request->idkategori,
            'kode' => $request->kode,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang
        ]);

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan!');
    }
}
