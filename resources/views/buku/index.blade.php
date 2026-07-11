@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">
            <i class="bi bi-book-half"></i>
            Data Buku
        </h4>

        <a href="{{ route('buku.create') }}" class="btn btn-light fw-bold">
            <i class="bi bi-plus-circle-fill"></i>
            Tambah Buku
        </a>

    </div>

    <div class="card-body">

        <form action="{{ route('buku.index') }}" method="GET" class="mb-4">

            <div class="input-group">

                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="text"
                    name="search"
                    class="form-control border-start-0"
                    placeholder="Cari kode buku atau judul..."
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
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($buku as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $item->kode_buku }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            {{ $item->judul }}
                        </td>

                        <td>{{ $item->penulis }}</td>

                        <td>{{ $item->penerbit }}</td>

                        <td>{{ $item->tahun }}</td>

                        <td>

                            @if($item->stok > 5)

                                <span class="badge bg-success">

                                    {{ $item->stok }}

                                </span>

                            @elseif($item->stok > 0)

                                <span class="badge bg-warning text-dark">

                                    {{ $item->stok }}

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Habis

                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('buku.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>

                            <form
                                action="{{ route('buku.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-book fs-1 text-secondary"></i>

                            <br>

                            <strong>Belum ada data buku.</strong>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection