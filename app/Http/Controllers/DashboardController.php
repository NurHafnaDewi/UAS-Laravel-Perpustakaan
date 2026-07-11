<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();

        $dipinjam = Peminjaman::where('status','Dipinjam')->count();

        $stok = Buku::sum('stok');

        $transaksi = Peminjaman::with('anggota','buku')
                        ->latest()
                        ->take(5)
                        ->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'dipinjam',
            'stok',
            'transaksi'
        ));
    }
}