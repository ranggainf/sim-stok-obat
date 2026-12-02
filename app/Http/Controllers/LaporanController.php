<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Setting;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        return view('laporan.index');
    }

    public function pdf(Request $request)
    {
        $validated = $request->validate([
            'periode' => ['required', 'in:1_hari,1_minggu,1_bulan,semua'],
            'estimasi' => ['required', 'in:none,kebutuhan_restok,perputaran_stok'],
        ]);

        $setting = Setting::query()->first();
        $setting = $setting ?: (object) [
            'nama_instansi' => 'Apotek Sim Obat',
            'alamat' => '-',
            'hari_peringatan_kedaluwarsa' => 30,
        ];

        $periodeLabels = [
            '1_hari' => 'Hari Ini',
            '1_minggu' => '7 Hari Terakhir',
            '1_bulan' => '30 Hari Terakhir',
            'semua' => 'Semua Periode',
        ];

        $movementsQuery = StockMovement::with(['obat', 'user']);

        if ($validated['periode'] === '1_hari') {
            $movementsQuery->whereDate('created_at', today());
        } elseif ($validated['periode'] === '1_minggu') {
            $movementsQuery->where('created_at', '>=', now()->subDays(7));
        } elseif ($validated['periode'] === '1_bulan') {
            $movementsQuery->where('created_at', '>=', now()->subDays(30));
        }

        $movements = $movementsQuery->latest()->get();
        $obats = Obat::orderBy('nama_obat')->get();

        $estimasi = [];
        if ($validated['estimasi'] === 'kebutuhan_restok') {
            foreach ($obats as $obat) {
                $estimasi[] = [
                    'nama_obat' => $obat->nama_obat,
                    'nilai' => max(0, $obat->stok_minimum - $obat->stok),
                ];
            }
        } elseif ($validated['estimasi'] === 'perputaran_stok') {
            foreach ($obats as $obat) {
                $jumlahMasuk = $movements->where('obat_id', $obat->id)->where('tipe', 'masuk')->sum('jumlah');
                $jumlahKeluar = $movements->where('obat_id', $obat->id)->where('tipe', 'keluar')->sum('jumlah');
                $estimasi[] = [
                    'nama_obat' => $obat->nama_obat,
                    'masuk' => $jumlahMasuk,
                    'keluar' => $jumlahKeluar,
                    'total' => $jumlahMasuk + $jumlahKeluar,
                ];
            }
        }

        $user = auth()->user();
        $kodeInstansi = '3F';
        $tanggalKode = now()->format('Ymd');
        $tiket = 'LP-' . strtoupper(str()->random(6));
        $nomorSurat = $kodeInstansi . '/LP-STOK/' . now()->format('Y/m') . '/' . $tanggalKode . '-' . substr($tiket, -6);

        $pdf = Pdf::loadView('laporan.pdf', [
            'setting' => $setting,
            'periode' => $validated['periode'],
            'periodeLabel' => $periodeLabels[$validated['periode']],
            'estimasiPilihan' => $validated['estimasi'],
            'obats' => $obats,
            'movements' => $movements,
            'estimasi' => $estimasi,
            'penginput' => $user,
            'kodeInstansi' => $kodeInstansi,
            'nomorSurat' => $nomorSurat,
            'tiket' => $tiket,
            'tanggal' => now()->format('d-m-Y'),
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-stok-obat-' . $tiket . '-' . now()->format('Y-m-d') . '.pdf');
    }
}
