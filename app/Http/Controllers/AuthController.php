<?php

namespace App\Http\Controllers;

use App\Mail\OtpPasswordResetMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'email' => 'Jika email terdaftar, kode OTP akan dikirim ke alamat tersebut.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        try {
            Mail::to($email)->send(new OtpPasswordResetMail($otp, $user->name));
        } catch (Throwable $exception) {
            report($exception);
        }

        $request->session()->put('otp_email', $email);

        return redirect()->route('password.otp.form')
            ->with('success', 'Kode OTP telah dikirim ke email Anda. Kode berlaku 10 menit.');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('otp_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = $request->session()->get('otp_email');
        $record = $email ? DB::table('password_reset_otps')->where('email', $email)->first() : null;

        if (!$record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Permintaan OTP tidak ditemukan. Silakan ulangi proses.']);
        }

        if (now()->greaterThan($record->expires_at)) {
            DB::table('password_reset_otps')->where('email', $email)->delete();
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.']);
        }

        if ($record->attempts >= 5) {
            DB::table('password_reset_otps')->where('email', $email)->delete();
            $request->session()->forget('otp_email');
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Percobaan OTP terlalu banyak. Silakan minta kode baru.']);
        }

        if (!Hash::check($request->otp, $record->otp_hash)) {
            DB::table('password_reset_otps')->where('email', $email)->increment('attempts');
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        $request->session()->put('otp_verified', true);

        return redirect()->route('password.reset.form');
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        if (!$request->session()->get('otp_verified') || !$request->session()->has('otp_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = $request->session()->get('otp_email');

        if (!$request->session()->get('otp_verified') || !$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Verifikasi OTP tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $request->session()->forget(['otp_email', 'otp_verified']);
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_otps')->where('email', $email)->delete();
        $request->session()->forget(['otp_email', 'otp_verified']);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diganti. Silakan masuk menggunakan password baru.');
    }
}
