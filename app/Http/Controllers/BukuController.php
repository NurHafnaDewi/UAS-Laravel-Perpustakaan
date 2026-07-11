<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $search = request('search');

    $buku = Buku::when($search, function ($query, $search) {
        return $query->where('judul', 'like', '%' . $search . '%')
                     ->orWhere('kode_buku', 'like', '%' . $search . '%');
    })->latest()->get();

    return view('buku.index', compact('buku'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'kode_buku' => 'required|unique:bukus,kode_buku',
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun' => 'required|digits:4',
        'stok' => 'required|integer|min:0',
    ]);

    Buku::create($request->all());

    return redirect()->route('buku.index')
        ->with('success', 'Data buku berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_buku' => 'required|unique:bukus,kode_buku,' . $id,
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        $buku = Buku::findOrFail($id);

        $buku->update($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $buku = Buku::findOrFail($id);

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}
