<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function redirectToGoogle()
    {
        $driver = Socialite::driver('google');
        if (app()->isLocal()) {
            $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
        }
        return $driver->redirect();
    }

    public function googleCallback(Request $request)
    {
        try {
            $driver = Socialite::driver('google');
            if (app()->isLocal()) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }
            $googleUser = $driver->user();

            $existingUser = User::where('email', $googleUser->getEmail())
                ->where('role', 'Admin')
                ->first();

            if (!empty($existingUser)) {
                $existingUser->update([
                    'google_id' => $googleUser->getId(),
                    'name' => $googleUser->getName() ?? $existingUser->name,
                    'avatar' => $googleUser->getAvatar() ?? $existingUser->avatar,
                ]);

                Auth::login($existingUser);
                return redirect('/produk')->with('success', 'Selamat datang kembali, Admin!');
            } else {
                return abort(403, 'Akses Ditolak. Hanya role Admin yang diizinkan masuk.');
            }
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Gagal melakukan otentikasi Google: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
