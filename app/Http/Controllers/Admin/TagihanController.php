<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotifikasiLog;
use App\Models\Tagihan;
use App\Services\NotifikasiService;
use App\Services\TagihanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function __construct(
        protected TagihanService $tagihanService,
        protected NotifikasiService $notifikasiService
    ) {}

    public function index(Request $request): View
    {
        $bulan = $request->integer('bulan') ?: now()->month;
        $tahun = $request->integer('tahun') ?: now()->year;

        $tagihanList = Tagihan::with(['anak', 'orangTua'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $totalLunas = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas')->sum('total_tagihan');
        $totalPending = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->where('status', '!=', 'lunas')->sum('total_tagihan');

        return view('admin.tagihan.index', compact('tagihanList', 'bulan', 'tahun', 'totalLunas', 'totalPending'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2024,2099'],
            'biaya_tambahan' => ['nullable', 'integer', 'min:0'],
        ]);

        $count = $this->tagihanService->generateTagihanBulanan(
            (int) $validated['bulan'],
            (int) $validated['tahun'],
            (int) ($validated['biaya_tambahan'] ?? 0)
        );

        return back()->with('success', "{$count} tagihan baru berhasil diterbitkan.");
    }

    public function verifikasi(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:lunas,belum_lunas'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $tagihan->update([
            'status' => $validated['status'],
            'tanggal_bayar' => $validated['status'] === 'lunas' ? ($tagihan->tanggal_bayar ?? now()) : null,
            'catatan' => $validated['catatan'] ?? $tagihan->catatan,
        ]);

        return back()->with('success', "Status tagihan {$tagihan->kode_tagihan} diperbarui menjadi {$validated['status']}.");
    }

    public function kirimPengingat(Tagihan $tagihan): RedirectResponse
    {
        $this->notifikasiService->kirimPengingatTagihan($tagihan);

        return back()->with('success', "Pengingat tagihan {$tagihan->kode_tagihan} berhasil dikirim ke Orang Tua via Email.");
    }

    public function exportPdf(Request $request): Response
    {
        $bulan = $request->integer('bulan') ?: now()->month;
        $tahun = $request->integer('tahun') ?: now()->year;

        $tagihanList = Tagihan::with(['anak', 'orangTua'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('kode_tagihan')
            ->get();

        $pdf = Pdf::loadView('admin.tagihan.pdf', compact('tagihanList', 'bulan', 'tahun'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("laporan-tagihan-{$bulan}-{$tahun}.pdf");
    }

    public function notifikasiIndex(): View
    {
        $logs = NotifikasiLog::with(['anak', 'user'])
            ->latest()
            ->paginate(25);

        return view('admin.tagihan.notifikasi', compact('logs'));
    }
}
