<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sim Obat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="grid min-h-screen place-items-center px-4">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-xl">
            <h1 class="text-2xl font-bold text-slate-900">Buat Password Baru</h1>
            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.reset') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div><label class="mb-1.5 block text-sm font-semibold">Password Baru</label><input type="password" name="password" required minlength="8" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600"></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Konfirmasi Password</label><input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600"></div>
                <button type="submit" class="w-full rounded-lg bg-teal-700 px-4 py-3 text-sm font-bold text-white hover:bg-teal-800">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</body>
</html>
