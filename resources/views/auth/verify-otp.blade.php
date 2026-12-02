<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Sim Obat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
    <div class="grid min-h-screen place-items-center px-4">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 shadow-xl">
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi OTP</h1>
            <p class="mt-2 text-sm text-slate-500">Masukkan 6 digit kode yang dikirim ke {{ session('otp_email') }}.</p>

            @if (session('success'))
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.otp.verify') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <input type="text" name="otp" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required autofocus placeholder="••••••" class="w-full rounded-lg border-slate-300 text-center text-2xl tracking-[0.5em] focus:border-teal-600 focus:ring-teal-600">
                <button type="submit" class="w-full rounded-lg bg-teal-700 px-4 py-3 text-sm font-bold text-white hover:bg-teal-800">Verifikasi OTP</button>
            </form>

            <form action="{{ route('password.email') }}" method="POST" class="mt-4">
                @csrf
                <input type="hidden" name="email" value="{{ session('otp_email') }}">
                <button type="submit" class="w-full text-sm font-semibold text-teal-700">Kirim ulang OTP</button>
            </form>
        </div>
    </div>
</body>
</html>
