<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // ❌ jangan pakai ini lagi
    // protected $redirectTo = '/home';

    /**
     * Redirect setelah login BERDASARKAN ROLE
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect('/admin');
        }

         if ($user->role === 'staff') {
            return redirect('/staff');
        }

        if ($user->role === 'member') {
            return redirect('/member');
        }

        return redirect('/home');
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
