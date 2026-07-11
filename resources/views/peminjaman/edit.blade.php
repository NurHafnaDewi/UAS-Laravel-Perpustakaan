@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Pengembalian Buku</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Anggota</label>
                <input type="text"
                       class="form-control"
                       value="{{ $peminjaman->anggota->nama }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text"
                       class="form-control"
                       value="{{ $peminjaman->buku->judul }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Tanggal Pinjam</label>
                <input type="text"
                       class="form-control"
                       value="{{ $peminjaman->tgl_pinjam }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Tanggal Kembali</label>
                <input type="text"
                       class="form-control"
                       value="{{ date('Y-m-d') }}"
                       readonly>
            </div>

            <button class="btn btn-success">
                Konfirmasi Pengembalian
            </button>

            <a href="{{ route('peminjaman.index') }}"
               class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

@endsection