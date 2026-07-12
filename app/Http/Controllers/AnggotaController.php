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
    $validated = $request->validate([
        'nama' => [
            'required',
            'regex:/^[a-zA-Z\s]+$/'
        ],
        'alamat' => 'required',
        'no_hp' => [
            'required',
            'regex:/^(\+62|08)[0-9]{8,11}$/'
        ],
        'email' => [
            'required',
            'email',
            'unique:anggotas,email'
        ],
    ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.regex' => 'Nama hanya boleh berisi huruf dan spasi.',

        'alamat.required' => 'Alamat wajib diisi.',

        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.regex' => 'Nomor HP harus diawali 08 atau +62 dan panjang 10-13 digit.',

        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',
    ]);

    Anggota::create($validated);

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
    $validated = $request->validate([
        'nama' => [
            'required',
            'regex:/^[a-zA-Z\s]+$/'
        ],
        'alamat' => 'required',
        'no_hp' => [
            'required',
            'regex:/^(\+62|08)[0-9]{8,11}$/'
        ],
        'email' => [
            'required',
            'email',
            'unique:anggotas,email,' . $id
        ],
    ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.regex' => 'Nama hanya boleh berisi huruf dan spasi.',

        'alamat.required' => 'Alamat wajib diisi.',

        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.regex' => 'Nomor HP harus diawali 08 atau +62 dan panjang 10-13 digit.',

        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',
    ]);

    $anggota = Anggota::findOrFail($id);

    $anggota->update($validated);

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
