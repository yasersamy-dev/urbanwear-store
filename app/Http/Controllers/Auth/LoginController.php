<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginFormRequest;

class LoginController extends Controller
{
    public function ShowLogin(){
        return view('Auth.login');
    }

    public function login(LoginFormRequest $request){
       $credentials = $request->only('email', 'password');
         if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
       
        if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
       }
        return redirect()->route('home.index');
    }

    return back()->withErrors([
        'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
    ]);
    }
}
