@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h2 class="fw-bold text-primary">
        <i class="bi bi-speedometer2"></i> Dashboard
    </h2>

    <p class="text-muted">
        Selamat Datang di Sistem Informasi Perpustakaan Sekolah
    </p>

    <div class="alert alert-primary shadow-sm">
        <i class="bi bi-calendar-event"></i>
        <strong>{{ date('l, d F Y') }}</strong>
    </div>

</div>


<div class="row g-4">

    <!-- Total Buku -->
    <div class="col-md-3">

        <div class="card dashboard-card">

            <div class="card-body">

                <div class="dashboard-icon">
                    <i class="bi bi-book-fill"></i>
                </div>

                <div class="dashboard-number">
                    {{ $totalBuku }}
                </div>

                <div class="dashboard-text">
                    Total Buku
                </div>

                <hr class="border-light opacity-25">

                <div class="dashboard-desc">
                    Koleksi buku perpustakaan
                </div>

            </div>

        </div>

    </div>


    <!-- Total Anggota -->

    <div class="col-md-3">

        <div class="card dashboard-card">

            <div class="card-body">

                <div class="dashboard-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="dashboard-number">
                    {{ $totalAnggota }}
                </div>

                <div class="dashboard-text">
                    Total Anggota
                </div>

                <hr class="border-light opacity-25">

                <div class="dashboard-desc">
                    Anggota perpustakaan
                </div>

            </div>

        </div>

    </div>


    <!-- Dipinjam -->

    <div class="col-md-3">

        <div class="card dashboard-card">

            <div class="card-body">

                <div class="dashboard-icon">
                    <i class="bi bi-arrow-left-right"></i>
                </div>

                <div class="dashboard-number">
                    {{ $dipinjam }}
                </div>

                <div class="dashboard-text">
                    Sedang Dipinjam
                </div>

                <hr class="border-light opacity-25">

                <div class="dashboard-desc">
                    Buku yang sedang dipinjam
                </div>

            </div>

        </div>

    </div>


    <!-- Total Stok -->

    <div class="col-md-3">

        <div class="card dashboard-card">

            <div class="card-body">

                <div class="dashboard-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div class="dashboard-number">
                    {{ $stok }}
                </div>

                <div class="dashboard-text">
                    Total Stok
                </div>

                <hr class="border-light opacity-25">

                <div class="dashboard-desc">
                    Jumlah stok tersedia
                </div>

            </div>

        </div>

    </div>

</div>



<div class="card mt-5">

    <div class="card-header">

        <i class="bi bi-clock-history"></i>

        Transaksi Terbaru

    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            @forelse($transaksi as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->anggota->nama }}</td>

                    <td>{{ $item->buku->judul }}</td>

                    <td>{{ $item->tgl_pinjam }}</td>

                    <td>

                        @if($item->status=="Dipinjam")

                            <span class="badge bg-warning text-dark">
                                Dipinjam
                            </span>

                        @else

                            <span class="badge bg-success">
                                Dikembalikan
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center">

                        Belum ada transaksi.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection