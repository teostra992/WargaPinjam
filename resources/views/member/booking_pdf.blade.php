<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Bukti Booking Fasilitas - WargaPinjam</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 15px;
            color: #1e293b;
            font-size: 11px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            color: #1e3a8a;
            font-size: 18px;
            letter-spacing: 1px;
        }
        .header p {
            margin: 2px 0;
            color: #64748b;
            font-size: 11px;
        }
        .info-card {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-card td {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .info-card strong {
            color: #1e3a8a;
            display: block;
            font-size: 10px;
            text-transform: uppercase;
        }
        .info-card span {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .data-booking {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .data-booking th, .data-booking td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
        }
        .data-booking th {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        .data-booking tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .center {
            text-align: center;
        }
        .notes {
            margin-top: 25px;
            padding: 12px;
            background-color: #eff6ff;
            border-left: 4px solid #2563eb;
            font-size: 10px;
            color: #1e40af;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
            border: none;
        }
        .signature-table td {
            border: none;
            width: 50%;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BUKTI RESERVASI FASILITAS WARGAPINJAM</h1>
        <p>Rukun Tetangga 05 / Rukun Warga 02 &bull; Kelurahan Harmoni</p>
        <p>Tunjukkan lembar bukti booking ini ke petugas posko RT/RW saat pengambilan barang.</p>
    </div>

    <table class="info-card">
        <tr>
            <td width="30%">
                <strong>ID Booking</strong>
                <span>{{ $data_booking[0]->id_booking ?? '-' }}</span>
            </td>
            <td width="35%">
                <strong>Nama Warga Peminjam</strong>
                <span>{{ $user->nama ?? ($data_booking[0]->anggota->nama ?? '-') }}</span>
                <div style="font-size: 10px; color: #64748b; margin-top: 2px;">{{ $user->alamat ?? '' }}</div>
            </td>
            <td width="35%">
                <strong>Batas Waktu Pengambilan</strong>
                <span style="color: #dc2626;">{{ \Carbon\Carbon::parse($data_booking[0]->batas_ambil)->format('d-m-Y H:i') }}</span>
                <div style="font-size: 9px; color: #dc2626;">(1x24 jam dari waktu booking)</div>
            </td>
        </tr>
    </table>

    <table class="data-booking">
        <thead>
            <tr>
                <th class="center" style="width: 25px;">No</th>
                <th>Kode Inventaris</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Lokasi Pengambilan</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($data_booking as $booking)
                @foreach ($booking->booking_detail as $detail)
                <tr>
                    <td class="center">{{ $no++ }}</td>
                    <td><strong>{{ $detail->buku->isbn ?? '-' }}</strong></td>
                    <td><strong>{{ $detail->buku->judul_buku ?? 'Barang' }}</strong></td>
                    <td>{{ $detail->buku->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $detail->buku->penerbit ?: 'Balai RW 02' }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="notes">
        <strong>Ketentuan Pengambilan & Peminjaman:</strong>
        <ol style="margin: 4px 0 0 15px; padding: 0;">
            <li>Barang yang sudah dibooking harus diambil paling lambat dalam waktu 1x24 jam.</li>
            <li>Apabila melewati batas waktu di atas dan tidak diambil, sistem akan membatalkan booking secara otomatis.</li>
            <li>Warga wajib menjaga kebersihan dan keutuhan fasilitas bersama warga.</li>
            <li>Keterlambatan pengembalian tanpa konfirmasi akan dikenakan tarif denda kas RT/RW per hari.</li>
        </ol>
    </div>

    <table class="signature-table">
        <tr>
            <td>
                Warga Peminjam,<br><br><br><br>
                <strong>( {{ $user->nama ?? 'Warga' }} )</strong>
            </td>
            <td>
                Petugas Posko RT/RW,<br><br><br><br>
                <strong>( ......................................... )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
