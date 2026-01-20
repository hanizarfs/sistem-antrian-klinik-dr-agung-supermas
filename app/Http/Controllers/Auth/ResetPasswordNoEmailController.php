<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class ResetPasswordNoEmailController extends Controller
{
    /**
     * Tampilkan form reset password.
     */
    public function create(Request $request, $token)
    {
        return view('auth.reset-password-direct', [
            'request' => $request,
            'token' => $token
        ]);
    }

    /**
     * Proses reset password langsung.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|confirmed|min:8',
            'token' => 'required'
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak ditemukan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
            'token.required' => 'Token reset password tidak ditemukan.'
        ]);

        // Ambil token
        $token = urldecode($request->token);

        // Cek token di tabel password_resets
        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $token)
            ->first();

        if (!$record || Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['email' => 'Token tidak valid atau kadaluarsa'])->withInput();
        }

        // Update password user
        $user = User::where('email', $request->email)->firstOrFail();
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token
        DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $token)
            ->delete();

        // Redirect ke login dengan sweetalert friendly
        return redirect()->route('login')->with('success', 'Password berhasil diubah!');
    }
}
