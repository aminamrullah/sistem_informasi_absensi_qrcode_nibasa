<?php

namespace App\Services;

use App\Models\Anak;
use App\Models\NotifikasiLog;
use App\Models\Pendaftaran;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifikasiService
{
    /**
     * Kirim notifikasi pengingat jemput anak via WhatsApp & Email.
     */
    public function kirimPengingatJemput(Anak $anak, string $channel = 'whatsapp'): NotifikasiLog
    {
        $anak->loadMissing('orangTua.user');
        $ortu = $anak->orangTua;
        $namaOrtu = $ortu?->nama_lengkap ?? 'Orang Tua';
        $pesan = "Assalamu'alaikum {$namaOrtu}, kami informasikan bahwa ananda {$anak->nama_lengkap} telah selesai mengikuti kegiatan hari ini di Nibasa Shibyan Daycare dan siap dijemput. Terima kasih.";

        if ($channel === 'email') {
            $email = $ortu?->user?->email ?? '';

            return $this->dispatchEmail(
                userId: $ortu?->user_id,
                anakId: $anak->id,
                jenis: 'pengingat_jemput',
                tujuan: $email,
                subject: "Pengingat Jemput Ananda {$anak->nama_lengkap} - Nibasa Daycare",
                pesan: $pesan
            );
        }

        return $this->dispatchWhatsApp(
            userId: $ortu?->user_id,
            anakId: $anak->id,
            jenis: 'pengingat_jemput',
            noHp: $ortu?->no_hp ?? '',
            pesan: $pesan
        );
    }

    /**
     * Kirim notifikasi pengingat tagihan bulanan via Email.
     */
    public function kirimPengingatTagihan(Tagihan $tagihan): NotifikasiLog
    {
        $tagihan->loadMissing(['anak', 'orangTua.user']);
        $ortu = $tagihan->orangTua;
        $anak = $tagihan->anak;
        $nominal = number_format($tagihan->total_tagihan, 0, ',', '.');
        $jatuhTempo = $tagihan->tanggal_jatuh_tempo->translatedFormat('d F Y');

        $pesan = "Yth. {$ortu?->nama_lengkap}, tagihan layanan daycare ananda {$anak?->nama_lengkap} ({$tagihan->kode_tagihan}) sebesar Rp {$nominal} jatuh tempo pada {$jatuhTempo}. Silakan unggah bukti pembayaran melalui Portal Orang Tua Nibasa Daycare.";

        return $this->dispatchEmail(
            userId: $ortu?->user_id,
            anakId: $anak?->id,
            jenis: 'pengingat_tagihan',
            tujuan: $ortu?->user?->email ?? '',
            subject: "Tagihan Bulanan {$tagihan->kode_tagihan} - Nibasa Daycare",
            pesan: $pesan
        );
    }

    /**
     * Kirim notifikasi status pendaftaran online.
     */
    public function kirimKonfirmasiPendaftaran(Pendaftaran $pendaftaran, string $pesan): NotifikasiLog
    {
        return $this->dispatchEmail(
            userId: null,
            anakId: $pendaftaran->anak_id,
            jenis: 'pendaftaran',
            tujuan: $pendaftaran->email_orang_tua,
            subject: "Informasi Pendaftaran {$pendaftaran->kode_pendaftaran} - Nibasa Daycare",
            pesan: $pesan
        );
    }

    protected function dispatchWhatsApp(?int $userId, ?int $anakId, string $jenis, string $noHp, string $pesan): NotifikasiLog
    {
        $url = config('services.whatsapp.url');
        $token = config('services.whatsapp.token');
        $status = 'simulasi';
        $responseLog = 'Gateway WhatsApp belum dikonfigurasi; pesan dicatat sebagai simulasi pengiriman lokal.';

        if ($url && $token && $noHp !== '') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->timeout(5)->post($url, [
                    'target' => $noHp,
                    'message' => $pesan,
                ]);

                $status = $response->successful() ? 'terkirim' : 'gagal';
                $responseLog = substr($response->body(), 0, 500);
            } catch (\Throwable $e) {
                $status = 'gagal';
                $responseLog = $e->getMessage();
                Log::warning('Gagal mengirim WA Gateway: '.$e->getMessage());
            }
        }

        return NotifikasiLog::create([
            'user_id' => $userId,
            'anak_id' => $anakId,
            'channel' => 'whatsapp',
            'jenis' => $jenis,
            'tujuan' => $noHp ?: '-',
            'pesan' => $pesan,
            'status' => $status,
            'response_log' => $responseLog,
            'sent_at' => now(),
        ]);
    }

    protected function dispatchEmail(?int $userId, ?int $anakId, string $jenis, string $tujuan, string $subject, string $pesan): NotifikasiLog
    {
        $status = 'simulasi';
        $responseLog = 'Email dicatat melalui mailer aplikasi.';

        if ($tujuan !== '') {
            try {
                Mail::raw($pesan, function ($message) use ($tujuan, $subject) {
                    $message->to($tujuan)->subject($subject);
                });
                $status = 'terkirim';
                $responseLog = 'Email berhasil diserahkan ke driver mail ('.config('mail.default').').';
            } catch (\Throwable $e) {
                $status = 'gagal';
                $responseLog = $e->getMessage();
                Log::warning('Gagal mengirim Email Notifikasi: '.$e->getMessage());
            }
        }

        return NotifikasiLog::create([
            'user_id' => $userId,
            'anak_id' => $anakId,
            'channel' => 'email',
            'jenis' => $jenis,
            'tujuan' => $tujuan ?: '-',
            'pesan' => $pesan,
            'status' => $status,
            'response_log' => $responseLog,
            'sent_at' => now(),
        ]);
    }
}
