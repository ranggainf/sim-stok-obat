<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $setting = Setting::query()->firstOrCreate([], [
            'nama_instansi' => 'Apotek Sim Obat',
            'alamat' => '-',
            'hari_peringatan_kedaluwarsa' => 30,
        ]);

        return view('pengaturan.index', compact('setting'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diganti.');
    }

    public function updateSystem(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'hari_peringatan_kedaluwarsa' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $setting = Setting::query()->firstOrCreate([]);
        $setting->update($validated);

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
