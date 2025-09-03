<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku - SD Negeri Pakem Purworejo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid black;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 20pt;
        }

        .kop-surat p {
            margin: 0;
            font-size: 12pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px 10px;
            text-align: left;
        }

        .ttd {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .ttd div {
            width: 40%;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <h2>SD NEGERI PAKEM PURWOREJO</h2>
        <p>Jalan Raya Pakem No.123, Purworejo, Jawa Tengah</p>
        <p>Telp. (0275) 1234567 | Email: info@sdnpakem.sch.id</p>
    </div>

    <h3 style="text-align:center;">LAPORAN DATA BUKU</h3>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Rak</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buku as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $b->id_buku }}</td>
                    <td>{{ $b->judul_buku }}</td>
                    <td>{{ $b->pengarang->nm_pengarang ?? '-' }}</td>
                    <td>{{ $b->penerbit->nm_penerbit ?? '-' }}</td>
                    <td>{{ $b->thn_terbit }}</td>
                    <td>{{ $b->kategori->jenis_buku ?? '-' }}</td>
                    <td>{{ $b->rak->nmr_rak ?? '-' }}</td>
                    <td>{{ $b->jumlah }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="ttd">
        <div>
            Petugas Perpustakaan,<br><br><br><br>
            (__________________)
        </div>
        <div>
            Kepala Sekolah,<br><br><br><br>
            (__________________)
        </div>
    </div>

</body>

</html>