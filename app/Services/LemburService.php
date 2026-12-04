<?php

namespace App\Services;

use App\Models\Karyawan;
use App\Models\Lembur;
use App\Models\User;
use Carbon\Carbon;

class LemburService
{
    /**
     * Karyawan mengajukan lembur
     */
    public function ajukanLembur(Karyawan $karyawan, array $data): Lembur
    {
        $jamMulai = Carbon::parse($data['tanggal'].' '.$data['jam_mulai']);
        $jamSelesai = Carbon::parse($data['tanggal'].' '.$data['jam_selesai']);

        if ($jamSelesai->lt($jamMulai)) {
            $jamSelesai->addDay();
        }

        $durasiMenit = (int) $jamMulai->diffInMinutes($jamSelesai);

        return Lembur::create([
            'karyawan_id' => $karyawan->id,
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'durasi_menit' => $durasiMenit,
            'alasan_lembur' => $data['alasan_lembur'],
            'status_persetujuan' => 'pending',
        ]);
    }

    /**
     * Admin / Pimpinan menyetujui pengajuan lembur
     */
    public function setujuiLembur(Lembur $lembur, User $admin, ?string $catatan = null): bool
    {
        return $lembur->update([
            'status_persetujuan' => 'approved',
            'disetujui_oleh' => $admin->id,
            'waktu_disetujui' => now(),
            'catatan_admin' => $catatan,
        ]);
    }

    /**
     * Admin / Pimpinan menolak pengajuan lembur
     */
    public function tolakLembur(Lembur $lembur, User $admin, ?string $catatan = null): bool
    {
        return $lembur->update([
            'status_persetujuan' => 'rejected',
            'disetujui_oleh' => $admin->id,
            'waktu_disetujui' => now(),
            'catatan_admin' => $catatan,
        ]);
    }
}
