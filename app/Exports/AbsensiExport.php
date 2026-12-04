<?php

namespace App\Exports;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        private int $bulan,
        private int $tahun,
        private ?int $karyawanId = null
    ) {}

    public function collection(): Collection
    {
        return Absensi::with(['karyawan', 'shift'])
            ->whereMonth('tanggal', $this->bulan)
            ->whereYear('tanggal', $this->tahun)
            ->when($this->karyawanId, fn ($q) => $q->where('karyawan_id', $this->karyawanId))
            ->orderBy('tanggal')
            ->get();
    }

    public function title(): string
    {
        return 'Absensi '.Carbon::create($this->tahun, $this->bulan)->translatedFormat('F Y');
    }

    public function headings(): array
    {
        return [
            'No', 'Tanggal', 'Nama Karyawan', 'NIK', 'Jabatan',
            'Shift', 'Jam Masuk', 'Jam Keluar', 'Durasi (Menit)', 'Status',
        ];
    }

    public function map($absensi): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $absensi->tanggal->format('d/m/Y'),
            $absensi->karyawan->nama_lengkap,
            $absensi->karyawan->nik,
            ucfirst($absensi->karyawan->jabatan),
            $absensi->shift?->nama_shift ?? '-',
            $absensi->waktu_masuk?->format('H:i:s') ?? '-',
            $absensi->waktu_keluar?->format('H:i:s') ?? '-',
            $absensi->durasi_menit ?? '-',
            ucfirst($absensi->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4CAF50'],
                ],
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            ],
        ];
    }
}
