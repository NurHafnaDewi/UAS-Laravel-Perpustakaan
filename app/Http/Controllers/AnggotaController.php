<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $search = request('search');

        $anggota = Anggota::when($search, function ($query, $search) {
            return $query->where('nama', 'like', '%' . $search . '%')
                         ->orWhere('email', 'like', '%' . $search . '%');
        })->latest()->get();

        return view('anggota.index', compact('anggota'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:anggotas,email',
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil ditambahkan.');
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
        $anggota = Anggota::findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email|unique:anggotas,email,' . $id,
        ]);

        $anggota = Anggota::findOrFail($id);

        $anggota->update($request->all());

        return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->delete();

        return redirect()->route('anggota.index')
                ->with('success', 'Data anggota berhasil dihapus.');

    }
}
