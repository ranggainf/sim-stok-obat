<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $query = Obat::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($query) use ($search) {
                $query->where('kode_obat', 'like', '%' . $search . '%')
                    ->orWhere('nama_obat', 'like', '%' . $search . '%');
            });
        }

        $status = $request->string('status')->toString();

        $warningDays = (int) (Setting::query()->value('hari_peringatan_kedaluwarsa') ?: 30);

        if ($status === 'menipis') {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($status === 'kedaluwarsa') {
            $query->whereNotNull('tanggal_kedaluwarsa')
                ->whereDate('tanggal_kedaluwarsa', '<=', now()->addDays($warningDays));
        }

        $obats = $query->latest('id')->paginate(10);
        $obats->appends($request->query());

        return view('obats.index', compact('obats', 'status', 'warningDays'));
    }

    public function create(): View
    {
        return view('obats.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        Obat::create($validated);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load(['stockMovements' => function ($query) {
            $query->latest();
        }]);

        return view('obats.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        return view('obats.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $rules = $this->rules($obat->id);
        $validated = $request->validate($rules);

        $obat->update($validated);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    private function rules(?int $obatId = null): array
    {
        return [
            'kode_obat' => [
                'required',
                'string',
                'max:255',
                Rule::unique('obats', 'kode_obat')->ignore($obatId),
            ],
            'nama_obat' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'tanggal_kedaluwarsa' => ['nullable', 'date'],
        ];
    }
}
