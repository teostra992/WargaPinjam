<?php

namespace App\Exports;

use App\Models\Pinjam;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PinjamExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Pinjam::with(['pinjam_detail.buku', 'pinjam_detail.petugas_kembali', 'petugas_pinjam', 'anggota'])
            ->whereHas('pinjam_detail', function ($q) {
                $q->where('status', 'Pinjam');
            });

        if (!empty($this->startDate) && !empty($this->endDate)) {
            $end = Carbon::parse($this->endDate)->endOfDay()->toDateTimeString();
            $query->whereBetween('tgl_pinjam', [$this->startDate, $end]);
        }

        return $query->orderBy('no_pinjam', 'DESC')->get();
    }

    public function map($row): array
    {
        $mappedRows = [];
        foreach ($row->pinjam_detail as $detail) {
            $mappedRows[] = [
                $row->no_pinjam,
                Carbon::parse($row->tgl_pinjam)->format('d-m-Y H:i'),
                $detail->tgl_kembali ? Carbon::parse($detail->tgl_kembali)->format('d-m-Y') : '-',
                $detail->buku->judul_buku ?? 'Barang Dihapus',
                $row->anggota->nama ?? 'Tidak Ada Anggota',
                $detail->status,
                'Rp ' . number_format($detail->denda, 0, ',', '.'),
                $row->petugas_pinjam->nama ?? 'Petugas RT/RW',
            ];
        }
        return $mappedRows;
    }

    public function headings(): array
    {
        return [
            'No Peminjaman',
            'Tanggal Pinjam',
            'Batas Kembali',
            'Nama Barang Fasilitas',
            'Peminjam (Warga)',
            'Status',
            'Denda / Hari (Jika Terlambat)',
            'Petugas Penyerah',
        ];
    }
}
