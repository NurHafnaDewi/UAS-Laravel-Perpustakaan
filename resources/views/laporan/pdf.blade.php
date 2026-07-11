<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Perpustakaan</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:5px;
        }

        p{
            text-align:center;
            margin-top:0;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table,th,td{
            border:1px solid black;
        }

        th{
            background:#e9e9e9;
        }

        th,td{
            padding:8px;
            text-align:center;
        }

    </style>

</head>
<body>

<h2>LAPORAN TRANSAKSI PERPUSTAKAAN</h2>

<p>Tanggal Cetak : {{ date('d-m-Y') }}</p>

<table>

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

    @foreach($laporan as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->anggota->nama }}</td>

            <td>{{ $item->buku->judul }}</td>

            <td>{{ $item->tgl_pinjam }}</td>

            <td>{{ $item->tgl_kembali ?? '-' }}</td>

            <td>{{ $item->status }}</td>

        </tr>

    @endforeach

    </tbody>

</table>

</body>
</html>