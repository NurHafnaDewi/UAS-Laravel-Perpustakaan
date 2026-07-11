@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            <i class="bi bi-people-fill"></i>
            Data Anggota
        </h4>

        <a href="{{ route('anggota.create') }}" class="btn btn-light fw-bold">
            <i class="bi bi-plus-circle-fill"></i>
            Tambah Anggota
        </a>

    </div>

    <div class="card-body">

        <form action="{{ route('anggota.index') }}" method="GET" class="mb-4">

            <div class="input-group">

                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="text"
                    name="search"
                    class="form-control border-start-0"
                    placeholder="Cari nama atau email..."
                    value="{{ request('search') }}"
                >

                <button class="btn btn-primary">
                    Cari
                </button>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th width="170">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($anggota as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">

                            <i class="bi bi-person-circle text-primary"></i>

                            {{ $item->nama }}

                        </td>

                        <td>{{ $item->alamat }}</td>

                        <td>

                            <span class="badge bg-info">

                                {{ $item->no_hp }}

                            </span>

                        </td>

                        <td>{{ $item->email }}</td>

                        <td>

                            <a href="{{ route('anggota.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form
                                action="{{ route('anggota.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus anggota ini?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-people fs-1 text-secondary"></i>

                            <br>

                            <strong>Belum ada data anggota.</strong>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection