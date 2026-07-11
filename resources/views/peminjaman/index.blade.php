@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">

            <i class="bi bi-arrow-left-right"></i>

            Data Peminjaman

        </h4>

        <a href="{{ route('peminjaman.create') }}"
           class="btn btn-light fw-bold">

            <i class="bi bi-plus-circle-fill"></i>

            Tambah Peminjaman

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Anggota</th>

                        <th>Buku</th>

                        <th>Tanggal Pinjam</th>

                        <th>Tanggal Kembali</th>

                        <th>Status</th>

                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($peminjaman as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            <i class="bi bi-person-circle text-primary"></i>

                            <strong>{{ $item->anggota->nama }}</strong>

                        </td>

                        <td>

                            <i class="bi bi-book-fill text-success"></i>

                            {{ $item->buku->judul }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}

                        </td>

                        <td>

                            @if($item->tgl_kembali)

                                {{ \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') }}

                            @else

                                -

                            @endif

                        </td>

                        <td>

                            @if($item->status=="Dipinjam")

                                <span class="badge bg-warning text-dark">

                                    <i class="bi bi-hourglass-split"></i>

                                    Dipinjam

                                </span>

                            @else

                                <span class="badge bg-success">

                                    <i class="bi bi-check-circle-fill"></i>

                                    Dikembalikan

                                </span>

                            @endif

                        </td>

                        <td>

                            @if($item->status=="Dipinjam")

                                <a href="{{ route('peminjaman.edit',$item->id) }}"
                                   class="btn btn-success btn-sm">

                                    <i class="bi bi-arrow-return-left"></i>

                                </a>

                            @endif

                            <form
                                action="{{ route('peminjaman.destroy',$item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5">

                            <i class="bi bi-arrow-left-right fs-1 text-secondary"></i>

                            <br>

                            <strong>Belum ada transaksi peminjaman.</strong>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection