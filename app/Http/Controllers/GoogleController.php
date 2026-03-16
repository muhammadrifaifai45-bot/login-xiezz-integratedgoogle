<?php

namespace App\Http\Controllers;
// Import library yang dibutuhkan
use App\Models\User; // Untuk interaksi dengan tabel users
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk mengurus login (session)
use Laravel\Socialite\Facades\Socialite; // Driver API Google
use Exception; // Untuk menangkap error jika terjadi masalah

class GoogleController extends Controller
{
    public function redirectToGoogle(){
        return Socialite::driver('google')->redirect();
    }

    public function handleGooglecallback(){
        try{
            $userGoogle = Socialite::driver('google')->user();

            $user = User::updateOrCreate([
                'email' => $userGoogle->email,
            ], [
                'name' => $userGoogle->name,
                'password' => bcrypt('123')
            ]);

            Auth::login($user);

            return redirect()->intended('dashboard');

        } catch (Exception $e) {
            return redirect('/login')->with('eror', 'gagal login: '. $e->getMessage());
        }
    }
}
