<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller
{
    // Tampilkan halaman login
    public function index()
    {


        return view('Page.Login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'password' => 'required|string|min:5',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            switch ($user->level ?? null) {
                case 1:
                    return redirect('/');
                case 2:
                    return redirect('/admin'); 
                case 3:
                    return redirect('/admin'); 
                default:
                    return redirect('/'); // fallback
            }
        }

        return back()->with('error', 'Username atau password salah!')->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth'); // kembali ke login
    }

    public function register()
{
    return view('Page.Register');
}

public function storeRegister(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:100|unique:user,username',
        'password' => 'required|string|min:5|confirmed',
    ]);

    User::create([
        'username' => $request->username,
        'password' => $request->password, // aman
        'level'    => 1,   // otomatis user biasa
        'prod_id'  => null // sesuai permintaan
    ]);

    return redirect()->route('auth')->with('success', 'Akun berhasil dibuat! Silakan login.');
}

}
