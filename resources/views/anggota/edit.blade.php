@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Edit Anggota</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('anggota.update',$anggota->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $anggota->nama }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          required>{{ $anggota->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="{{ $anggota->no_hp }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ $anggota->email }}"
                       required>
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('anggota.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection