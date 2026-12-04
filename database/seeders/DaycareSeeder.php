<?php

namespace Database\Seeders;

use App\Models\AktivitasAnak;
use App\Models\Anak;
use App\Models\Karyawan;
use App\Models\NotifikasiLog;
use App\Models\OrangTua;
use App\Models\Pendaftaran;
use App\Models\PresensiAnak;
use App\Models\Tagihan;
use App\Models\TumbuhKembang;
use App\Models\User;
use App\Services\GrowthAnalyzerService;
use App\Services\TagihanService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DaycareSeeder extends Seeder
{
    public function run(): void
    {
        $growthAnalyzer = app(GrowthAnalyzerService::class);
        $tagihanService = app(TagihanService::class);

        $pengasuhIds = Karyawan::whereIn('jabatan', ['guru', 'karyawan'])->pluck('id')->all();
        $kecamatanList = ['Karang Tengah', 'Ciledug', 'Larangan', 'Cipondoh', 'Pondok Aren'];
        $paketList = ['fullday', 'fullday', 'reguler', 'halfday'];

        // Akun Orang Tua Demo Utama
        $demoUser = User::firstOrCreate(
            ['email' => 'orangtua@nibasa.id'],
            [
                'name' => 'Ibu Rina Kusuma',
                'password' => Hash::make('password123'),
                'role' => 'orang_tua',
            ]
        );

        $demoOrtu = OrangTua::firstOrCreate(
            ['user_id' => $demoUser->id],
            [
                'nama_lengkap' => 'Ibu Rina Kusuma',
                'no_hp' => '081211223344',
                'alamat' => 'Jl. HOS Cokroaminoto No. 18, Karang Tengah, Tangerang',
                'domisili_kecamatan' => 'Karang Tengah',
                'pekerjaan' => 'Karyawan Swasta',
                'hubungan' => 'ibu',
            ]
        );

        $anakSamples = [
            ['nama' => 'Zaydan Alfarizi', 'jk' => 'L', 'usia_bln' => 28, 'paket' => 'fullday', 'kec' => 'Karang Tengah'],
            ['nama' => 'Aisyah Humaira', 'jk' => 'P', 'usia_bln' => 18, 'paket' => 'fullday', 'kec' => 'Karang Tengah'],
            ['nama' => 'Rayyan Pratama', 'jk' => 'L', 'usia_bln' => 38, 'paket' => 'reguler', 'kec' => 'Ciledug'],
            ['nama' => 'Nadia Azzahra', 'jk' => 'P', 'usia_bln' => 10, 'paket' => 'halfday', 'kec' => 'Larangan'],
            ['nama' => 'Arka Mahendra', 'jk' => 'L', 'usia_bln' => 45, 'paket' => 'fullday', 'kec' => 'Cipondoh'],
            ['nama' => 'Khadijah Salsabila', 'jk' => 'P', 'usia_bln' => 30, 'paket' => 'fullday', 'kec' => 'Karang Tengah'],
            ['nama' => 'Bilal Ramadhan', 'jk' => 'L', 'usia_bln' => 22, 'paket' => 'reguler', 'kec' => 'Pondok Aren'],
            ['nama' => 'Hana Pertiwi', 'jk' => 'P', 'usia_bln' => 52, 'paket' => 'fullday', 'kec' => 'Ciledug'],
            ['nama' => 'Gibran Wijaya', 'jk' => 'L', 'usia_bln' => 14, 'paket' => 'halfday', 'kec' => 'Karang Tengah'],
            ['nama' => 'Salma Khairunnisa', 'jk' => 'P', 'usia_bln' => 33, 'paket' => 'fullday', 'kec' => 'Cipondoh'],
            ['nama' => 'Fathan Hakim', 'jk' => 'L', 'usia_bln' => 25, 'paket' => 'reguler', 'kec' => 'Larangan'],
            ['nama' => 'Mikayla Putri', 'jk' => 'P', 'usia_bln' => 8, 'paket' => 'halfday', 'kec' => 'Karang Tengah'],
            ['nama' => 'Daffa Kurniawan', 'jk' => 'L', 'usia_bln' => 42, 'paket' => 'fullday', 'kec' => 'Pondok Aren'],
            ['nama' => 'Syifa Nuraini', 'jk' => 'P', 'usia_bln' => 20, 'paket' => 'fullday', 'kec' => 'Ciledug'],
            ['nama' => 'Umar Abdullah', 'jk' => 'L', 'usia_bln' => 50, 'paket' => 'reguler', 'kec' => 'Karang Tengah'],
        ];

        foreach ($anakSamples as $idx => $sample) {
            if ($idx < 2) {
                $ortu = $demoOrtu;
            } else {
                $emailOrtu = "ortu{$idx}@nibasa.id";
                $u = User::firstOrCreate(
                    ['email' => $emailOrtu],
                    [
                        'name' => 'Wali '.$sample['nama'],
                        'password' => Hash::make('password123'),
                        'role' => 'orang_tua',
                    ]
                );
                $ortu = OrangTua::firstOrCreate(
                    ['user_id' => $u->id],
                    [
                        'nama_lengkap' => 'Wali '.$sample['nama'],
                        'no_hp' => '0813'.str_pad((string) (10000000 + $idx * 12345), 8, '0', STR_PAD_LEFT),
                        'alamat' => "Jl. Raya {$sample['kec']} No. ".($idx + 10),
                        'domisili_kecamatan' => $sample['kec'],
                        'pekerjaan' => $idx % 2 === 0 ? 'Pegawai Negeri' : 'Karyawan Swasta',
                        'hubungan' => $idx % 3 === 0 ? 'ayah' : 'ibu',
                    ]
                );
            }

            $kodeAnak = sprintf('ANK-2026-%03d', $idx + 1);
            $tglLahir = Carbon::now()->subMonths($sample['usia_bln'])->startOfMonth();

            $anak = Anak::firstOrCreate(
                ['kode_anak' => $kodeAnak],
                [
                    'orang_tua_id' => $ortu->id,
                    'pengasuh_id' => ! empty($pengasuhIds) ? $pengasuhIds[$idx % count($pengasuhIds)] : null,
                    'nama_lengkap' => $sample['nama'],
                    'nama_panggilan' => explode(' ', $sample['nama'])[0],
                    'jenis_kelamin' => $sample['jk'],
                    'tanggal_lahir' => $tglLahir,
                    'kelompok_usia' => Anak::tentukanKelompokUsia($tglLahir),
                    'paket_layanan' => $sample['paket'],
                    'alergi_catatan_medis' => $idx % 4 === 0 ? 'Alergi makanan laut ringan' : null,
                    'domisili_kecamatan' => $sample['kec'],
                    'consent_foto_web' => $idx % 2 === 0,
                    'consent_data_medis' => true,
                    'consent_signed_at' => now()->subDays(10),
                    'status' => 'aktif',
                ]
            );

            // Seed Presensi Anak 5 hari terakhir
            for ($d = 0; $d < 5; $d++) {
                $tgl = now()->subDays($d)->toDateString();
                PresensiAnak::firstOrCreate(
                    ['anak_id' => $anak->id, 'tanggal' => $tgl],
                    [
                        'jam_datang' => '07:4'.($idx % 9),
                        'jam_jemput' => $d === 0 ? null : ($sample['paket'] === 'halfday' ? '12:30' : ($sample['paket'] === 'reguler' ? '15:10' : '16:55')),
                        'pengantar' => 'Ibu',
                        'penjemput' => $d === 0 ? null : 'Ayah',
                        'status' => ($idx === 7 && $d === 2) ? 'sakit' : 'hadir',
                        'suhu_tubuh' => 36.4 + (($idx % 5) * 0.1),
                    ]
                );
            }

            // Seed Buku Penghubung sesuai Jadwal Harian nibasa.id
            AktivitasAnak::firstOrCreate(
                ['anak_id' => $anak->id, 'tanggal' => today()->toDateString(), 'waktu' => '08:45'],
                [
                    'pengasuh_id' => $anak->pengasuh_id,
                    'kategori' => 'kegiatan',
                    'judul' => 'Circle Time, Pengenalan Tauhid & Tahsin',
                    'deskripsi' => 'Mengikuti circle time pagi, sholat Dhuha, serta pengenalan hafalan surat pendek bersama pengasuh.',
                    'mood' => 'ceria',
                ]
            );

            AktivitasAnak::firstOrCreate(
                ['anak_id' => $anak->id, 'tanggal' => today()->toDateString(), 'waktu' => '11:30'],
                [
                    'pengasuh_id' => $anak->pengasuh_id,
                    'kategori' => 'makan',
                    'judul' => 'Pendidikan Keluarga Makan (Makan Siang)',
                    'deskripsi' => 'Membiasakan cuci tangan dan berdoa sebelum makan; menghabiskan 1 porsi menu bergizi.',
                    'mood' => 'ceria',
                ]
            );

            AktivitasAnak::firstOrCreate(
                ['anak_id' => $anak->id, 'tanggal' => today()->toDateString(), 'waktu' => '13:00'],
                [
                    'pengasuh_id' => $anak->pengasuh_id,
                    'kategori' => 'tidur',
                    'judul' => 'Tidur Siang Terjadwal (13.00-15.00 WIB)',
                    'deskripsi' => 'Tidur siang nyenyak dan dilanjutkan persiapan mandi serta sholat Ashar.',
                    'mood' => 'tenang',
                ]
            );

            // Seed Growth Tracker (3 bulan terakhir)
            for ($m = 2; $m >= 0; $m--) {
                $tglUkur = now()->subMonths($m)->startOfMonth()->addDays(4);
                $usiaSaatUkur = max(1, $sample['usia_bln'] - $m);
                $berat = round(3.8 + ($usiaSaatUkur * 0.27) + ($idx % 3) * 0.3, 1);
                $tinggi = round(52.0 + ($usiaSaatUkur * 1.15), 1);

                TumbuhKembang::firstOrCreate(
                    ['anak_id' => $anak->id, 'tanggal_ukur' => $tglUkur->toDateString()],
                    [
                        'usia_bulan' => $usiaSaatUkur,
                        'berat_badan_kg' => $berat,
                        'tinggi_badan_cm' => $tinggi,
                        'lingkar_kepala_cm' => round(35 + ($usiaSaatUkur * 0.35), 1),
                        'status_gizi' => $growthAnalyzer->estimasiStatusGizi($usiaSaatUkur, $berat, $tinggi),
                        'catatan_perkembangan' => 'Motorik kasar & halus berkembang aktif sesuai tahapan usia.',
                    ]
                );
            }
        }

        // Seed Pendaftaran Pending dari Web Publik
        Pendaftaran::firstOrCreate(
            ['kode_pendaftaran' => 'REG-20261127-DEMO'],
            [
                'nama_orang_tua' => 'Bapak Hendra Saputra',
                'email_orang_tua' => 'hendra@gmail.com',
                'no_hp_orang_tua' => '081987654321',
                'alamat' => 'Jl. Raden Fatah No. 5, Ciledug, Tangerang',
                'domisili_kecamatan' => 'Ciledug',
                'hubungan' => 'ayah',
                'nama_anak' => 'Kiano Saputra',
                'jenis_kelamin' => 'L',
                'tanggal_lahir_anak' => now()->subMonths(24)->toDateString(),
                'paket_layanan' => 'fullday',
                'alergi_catatan_medis' => 'Tidak ada alergi',
                'consent_privasi_uupdp' => true,
                'consent_foto_publikasi' => true,
                'consent_ip' => '127.0.0.1',
                'consent_at' => now()->subDay(),
                'status' => 'pending',
            ]
        );

        // Generate Tagihan Bulan Ini
        $tagihanService->generateTagihanBulanan(now()->month, now()->year);
        Tagihan::where('anak_id', '<=', 5)->update(['status' => 'lunas', 'tanggal_bayar' => now()->subDays(3)]);

        NotifikasiLog::firstOrCreate(
            ['tujuan' => '081211223344', 'jenis' => 'pengingat_jemput'],
            [
                'user_id' => $demoUser->id,
                'anak_id' => Anak::first()?->id,
                'channel' => 'whatsapp',
                'pesan' => 'Simulasi notifikasi pengingat jemput otomatis Nibasa Shibyan Daycare.',
                'status' => 'simulasi',
                'sent_at' => now(),
            ]
        );
    }
}
