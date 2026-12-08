<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Laporan Transaksi Peminjaman - WargaPinjam</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            font-size: 11px;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1e3a8a;
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0 0;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            text-align: left;
        }
        th {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEM PEMINJAMAN FASILITAS WARGAPINJAM</h1>
        <p>Pengurus Lingkungan RT 05 / RW 02 - Laporan Rekapitulasi Peminjaman Fasilitas</p>
        <p><strong>Periode:</strong> {{ $startDate ?: 'Semua Tanggal' }} s/d {{ $endDate ?: 'Sekarang' }} &bull; <strong>Dicetak pada:</strong> {{ date('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 25px;">No</th>
                <th>No Pinjam</th>
                <th>Tgl Pinjam</th>
                <th>Peminjam (Warga)</th>
                <th>Barang Fasilitas</th>
                <th>Batas Kembali</th>
                <th class="center">Status</th>
                <th>Petugas Penyerah</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($data_pinjam as $pinjam)
                @foreach ($pinjam->pinjam_detail as $detail)
                <tr>
                    <td class="center">{{ $no++ }}</td>
                    <td><strong>{{ $pinjam->no_pinjam }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ $pinjam->anggota->nama ?? '-' }}</td>
                    <td>{{ $detail->buku->judul_buku ?? 'Barang' }}</td>
                    <td>{{ $detail->tgl_kembali ? \Carbon\Carbon::parse($detail->tgl_kembali)->format('d-m-Y') : '-' }}</td>
                    <td class="center">{{ $detail->status }}</td>
                    <td>{{ $pinjam->petugas_pinjam->nama ?? 'Admin RT/RW' }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak otomatis oleh Sistem Inventaris WargaPinjam</p>
    </div>
</body>
</html>
