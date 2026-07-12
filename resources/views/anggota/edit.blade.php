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
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $anggota->nama) }}">

    @error('nama')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea name="alamat"
              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>

    @error('alamat')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label>No HP</label>
    <input type="text"
           name="no_hp"
           class="form-control @error('no_hp') is-invalid @enderror"
           value="{{ old('no_hp', $anggota->no_hp) }}">

    @error('no_hp')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $anggota->email) }}">

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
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