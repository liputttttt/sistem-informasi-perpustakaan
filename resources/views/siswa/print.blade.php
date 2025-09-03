<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota Perpustakaan</title>
    <style>
        @page {
            size: 30.5cm 21.5cm landscape;
            margin: 0.5cm;
        }

        body {
            font-family: sans-serif;
            font-size: 10pt;
            margin: 0;
        }

        .container {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: space-between;
            padding: 1cm;
            box-sizing: border-box;
            transform: scale(0.9);
            /* Skala isi halaman */
            transform-origin: top left;
        }

        .left,
        .right {
            width: 48%;
            font-size: 9pt;
        }

        .title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-size: 12pt;
        }

        .profil {
            display: flex;
            justify-content: space-between;
        }

        .data {
            width: 65%;
        }

        .data p {
            margin: 2px 0;
        }

        .foto {
            width: 3cm;
            height: 4cm;
            text-align: center;
            border: 1px solid black;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }


        .peringatan {
            border: 1px solid black;
            padding: 5px;
            margin-top: 10px;
            font-size: 9pt;
        }

        .ttd {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 9pt;
        }

        .ttd div {
            text-align: center;
            width: 48%;
        }

        .ttd p {
            margin: 5px 0;
        }

        .riwayat table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }

        .riwayat th,
        .riwayat td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        .riwayat th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Kiri -->
        <div class="left">
            <div class="title">
                KARTU ANGGOTA PERPUSTAKAAN<br>
                "SD NEGERI PAKEM"<br>
                KEC. GEBANG KAB. PURWOREJO
            </div>

            <div class="profil">
                <div class="data">
                    <p><strong>Nama</strong> : {{ $detail['nm_siswa'] }}</p>
                    <p><strong>Jenis Kelamin</strong> : {{ $detail['jenis_kelamin'] }}</p>
                    <p><strong>NISN</strong> : {{ $detail['nisn'] }}</p>
                    <p><strong>Tempat Lahir</strong> : {{ $detail['tempat_lahir'] }}</p>
                    <p><strong>Tanggal Lahir</strong> : {{ $detail['tgl_lahir'] }}</p>

                    <p><strong>Berlaku Sampai</strong> : {{ $detail['masa_berlaku'] ?? '30-06-2024' }}</p>
                    <p><strong>Kelas</strong> : {{ $detail['kelas'] }}</p>
                </div>
                <div class="foto">
                    <img src="{{ asset('uploads/foto_siswa/' . $detail['foto_siswa']) }}" alt="Foto Siswa">

                </div>
            </div>

            <div class="peringatan">
                <strong>PERINGATAN:</strong><br>
                1. Kartu ini tidak boleh dipergunakan orang lain.<br>
                2. Wajib menunjukkan kartu kepada petugas jika hendak meminjam buku.<br>
                3. Terlambat mengembalikan buku, dikenakan denda sesuai peraturan.<br>
                4. Peliharalah buku dan kartu dengan sebaik-baiknya.<br>
                5. Jika kehilangan kartu, mohon lapor kepada petugas.
            </div>

            <div class="ttd">
                <div>
                    <p>Mengetahui,<br><strong>Kepala Sekolah</strong></p>
                    <br><br><br>
                    <p><u>Barno, S.Pd. M.Pd
                        </u><br>NIP. 19670606 200312 1 002
                    </p>
                </div>
                <div>
                    <p>Purworejo, {{ \Carbon\Carbon::now()->format('d F Y') }}<br><strong>Koordinator
                            Perpustakaan</strong></p>
                    <br><br><br>
                    <p><u>Ngatini, S.Pd.SD.
                        </u><br>NIP 19700208 200801 2 013
                    </p>
                </div>
            </div>
        </div>

        <!-- Kanan -->
        <div class="right">
            <div class="title">Riwayat Peminjaman</div>
            <div class="riwayat">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul / Kode koleksi</th>
                            <th>Tgl. Pinjam</th>
                            <th>Tgl. Kmbli</th>
                            <th>Paraf</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 1; $i <= 17; $i++)
                            <tr>
                                <td>{{ $i }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>