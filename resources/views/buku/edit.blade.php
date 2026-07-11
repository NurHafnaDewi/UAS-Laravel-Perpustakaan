@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Edit Buku</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('buku.update', $buku->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Buku</label>
                <input type="text" name="kode_buku" class="form-control"
                       value="{{ $buku->kode_buku }}" required>
            </div>

            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control"
                       value="{{ $buku->judul }}" required>
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control"
                       value="{{ $buku->penulis }}" required>
            </div>

            <div class="mb-3">
                <label>Penerbit</label>
                <input type="text" name="penerbit" class="form-control"
                       value="{{ $buku->penerbit }}" required>
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control"
                       value="{{ $buku->tahun }}" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="{{ $buku->stok }}" required>
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection