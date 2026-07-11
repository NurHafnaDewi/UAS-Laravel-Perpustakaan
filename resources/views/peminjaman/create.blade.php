@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Tambah Peminjaman</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('peminjaman.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Anggota</label>

                <select name="anggota_id" class="form-control">

                    @foreach($anggota as $item)

                        <option value="{{ $item->id }}">

                            {{ $item->nama }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Buku</label>

                <select name="buku_id" class="form-control">

                    @foreach($buku as $item)

                        <option value="{{ $item->id }}">

                            {{ $item->judul }}
                            (Stok : {{ $item->stok }})

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Tanggal Pinjam</label>

                <input
                    type="date"
                    name="tgl_pinjam"
                    class="form-control"
                    required>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="{{ route('peminjaman.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection