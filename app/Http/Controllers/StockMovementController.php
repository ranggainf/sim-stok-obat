<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = StockMovement::with(['obat', 'user'])
            ->latest()
            ->paginate(15);

        $obats = Obat::orderBy('nama_obat')->get();

        return view('movements.index', compact('movements', 'obats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'obat_id' => ['required', 'integer', 'exists:obats,id'],
            'tipe' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $obat = Obat::whereKey($validated['obat_id'])->lockForUpdate()->firstOrFail();

            if ($validated['tipe'] === 'keluar' && $validated['jumlah'] > $obat->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok {$obat->nama_obat} tidak cukup. Stok saat ini: {$obat->stok}, jumlah keluar: {$validated['jumlah']}.",
                ]);
            }

            StockMovement::create([
                ...$validated,
                'user_id' => auth()->id(),
            ]);

            if ($validated['tipe'] === 'masuk') {
                $obat->increment('stok', $validated['jumlah']);
            } else {
                $obat->decrement('stok', $validated['jumlah']);
            }
        });

        return redirect()->back()
            ->with('success', 'Transaksi stok berhasil dicatat.');
    }
}
