<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::where('email', $request->email)
            ->where('name', $request->name)
            ->where('role', 'admin')
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Identifiants invalides. Vérifiez le nom, l’email ou le mot de passe.'])->withInput($request->only('name','email'));
        }

        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended('/vendor/dashboard');
    }
}
