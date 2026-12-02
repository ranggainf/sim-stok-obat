<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $petugas = User::query()
            ->where('role', 'petugas')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('petugas.index', compact('petugas'));
    }

    public function create(): View
    {
        return view('petugas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'petugas',
        ]);

        return redirect()->route('petugas.index')->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(User $petuga): View
    {
        abort_if($petuga->role !== 'petugas', 404);
        return view('petugas.edit', ['petugas' => $petuga]);
    }

    public function update(Request $request, User $petuga): RedirectResponse
    {
        abort_if($petuga->role !== 'petugas', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($petuga->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $petuga->name = $validated['name'];
        $petuga->email = $validated['email'];
        if (!empty($validated['password'])) {
            $petuga->password = $validated['password'];
        }
        $petuga->save();

        return redirect()->route('petugas.index')->with('success', 'Akun petugas berhasil diperbarui.');
    }

    public function destroy(User $petuga): RedirectResponse
    {
        abort_if($petuga->role !== 'petugas', 404);
        $petuga->delete();

        return redirect()->route('petugas.index')->with('success', 'Akun petugas berhasil dihapus.');
    }
}
