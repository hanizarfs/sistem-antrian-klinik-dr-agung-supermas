<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;


class PasswordResetNoEmailController extends Controller
{
    // Tampilkan form input email
    public function create()
    {
        return view('auth.forgot-password');
    }

    // Handle submit email → buat token → langsung redirect ke reset password
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Generate token
        $token = Str::random(64);

        // Simpan token di tabel password_resets
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );

        // Redirect langsung ke form reset password
        return redirect()->route('password.reset', [
            'token' => urlencode($token), // urlencode supaya aman di URL
            'email' => $request->email
        ]);
    }
}
