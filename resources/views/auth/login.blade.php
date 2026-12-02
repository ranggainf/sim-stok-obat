<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sim Obat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="grid min-h-screen place-items-center px-4">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-xl">
            <div class="mb-6 text-center">
                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-teal-600 text-2xl font-bold text-white">+</div>
                <h1 class="mt-4 text-2xl font-bold text-slate-900">Masuk ke Sim Obat</h1>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun Admin atau Petugas Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    Ingat saya
                </label>
                <button type="submit" class="w-full rounded-lg bg-teal-700 px-4 py-3 text-sm font-bold text-white hover:bg-teal-800">Masuk</button>
                <a href="{{ route('password.request') }}" class="block text-center text-sm font-semibold text-teal-700 hover:text-teal-900">Lupa Password?</a>
            </form>
        </div>
    </div>
</body>
</html>
