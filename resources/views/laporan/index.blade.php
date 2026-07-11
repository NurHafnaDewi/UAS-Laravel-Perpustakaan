@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">

            <i class="bi bi-file-earmark-text-fill"></i>

            Laporan Peminjaman Buku

        </h4>

        <a href="{{ route('laporan.pdf') }}"
           class="btn btn-danger fw-bold">

            <i class="bi bi-file-earmark-pdf-fill"></i>

            Cetak PDF

        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama Anggota</th>

                        <th>Judul Buku</th>

                        <th>Tanggal Pinjam</th>

                        <th>Tanggal Kembali</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($laporan as $item)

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

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>

                            <br>

                            <strong>Belum ada data laporan.</strong>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection