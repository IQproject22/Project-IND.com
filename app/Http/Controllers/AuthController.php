<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }



   public function registerProcess(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255|unique:users',
        'password' => 'required|string|min:1',
        'phone' => 'required',
        'alamat' => 'required'
    ]);

    $user = User::create([
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'phone' => $request->phone,
        'alamat' => $request->alamat,
        'role_id' => 2, // Default role_id untuk pengguna biasa
    ]);

    Auth::login($user);

    return redirect('/home')->with('success', 'Registrasi berhasil! Anda telah masuk.');
}


   public function authenticating(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user(); // Get the authenticated user

        // Check the user's role and redirect accordingly
        if ($user->role_id == 1) {
            // If the user is an admin, redirect to the dashboard if the intended URL is dashboard,
            // otherwise, redirect to the intended URL or the admin dashboard
            return redirect()->intended('/dashboard')->with('success', 'Login berhasil sebagai Admin!');
        } elseif ($user->role_id == 2) {
            // If the user is a client, redirect to the home page if the intended URL is home,
            // otherwise, redirect to the intended URL or the home page
            return redirect()->intended('/home')->with('success', 'Login berhasil sebagai User E-commerce!');
        } else {
            // For other roles, redirect to the intended URL or the default page
            return redirect()->intended('/')->with('success', 'Login berhasil!');
        }
    } else {
        // If authentication fails, return to the login page with an error message
        return redirect()->route('login')->withInput()->withErrors(['message' => 'Kombinasi username dan password tidak valid.']);
    }
}



    public function logout()
{
    Auth::logout();

    return redirect('/login')->with('success', 'Anda telah berhasil keluar.');
}
}



    // public function authenticating(Request $r)
    // {
    //     $credentials = $r->validate([
    //         'username' => ['required'],
    //         'password' => ['required'],
    //     ]);

    //     //         if (Auth::attempt($credentials)) {
    //     //     // Jika autentikasi berhasil, lempar pengguna ke halaman dashboard
    //     //     return redirect()->route('/');
    //     // } else {
    //     //     // Jika autentikasi gagal, kembalikan pengguna ke halaman login dengan pesan kesalahan
    //     //     return redirect()->back()->withInput()->withErrors(['username' => 'Kombinasi username dan password tidak valid.']);
    //     // }
    //   if (Auth::attempt($credentials)) {
    //         // Set session flash untuk menyimpan pesan sukses
    //         $r->session()->flash('success', 'Login berhasil!');

    //         // Redirect ke halaman dashboard
    //         return redirect()->route('home');
    //     } else {
    //         // Set session flash untuk menyimpan pesan error
    //         $r->session()->flash('error', 'Kombinasi username dan password tidak valid.');

    //         // Redirect kembali ke halaman login dengan input sebelumnya
    //         return redirect()->route('login')->withInput();
    //     }




    // }
