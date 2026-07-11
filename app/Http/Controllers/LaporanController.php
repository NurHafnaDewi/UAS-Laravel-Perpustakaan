<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Peminjaman;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Peminjaman::with('anggota', 'buku')
                    ->latest()
                    ->get();
        
        return view('laporan.index', compact('laporan'));
    }

    public function pdf()
    {
        $laporan = Peminjaman::with('anggota', 'buku')
                ->latest()
                ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('laporan'));

        return $pdf->stream('laporan-perpustakaan.pdf');
    }
}   