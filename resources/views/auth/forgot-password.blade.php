<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Sim Obat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="grid min-h-screen place-items-center px-4">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-xl">
            <h1 class="text-2xl font-bold text-slate-900">Lupa Password</h1>
            <p class="mt-2 text-sm text-slate-500">Masukkan email akun Anda. Kami akan mengirimkan kode OTP 6 digit.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
                </div>
                <button type="submit" class="w-full rounded-lg bg-teal-700 px-4 py-3 text-sm font-bold text-white hover:bg-teal-800">Kirim OTP</button>
            </form>
            <a href="{{ route('login') }}" class="mt-5 block text-center text-sm font-semibold text-teal-700">← Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
