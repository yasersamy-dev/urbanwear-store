<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginFormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function ShowLogin(){
        return view('Auth.login');
    }

    public function login(LoginFormRequest $request){

    $key = Str::lower($request->email).'|'.$request->ip();

        if(RateLimiter::tooManyAttempts($key, 5)){
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "لقد تجاوزت عدد المحاولات. يرجى المحاولة مرة أخرى بعد $seconds ثانية."]);
        }
       $credentials = $request->only('email', 'password');
         if (Auth::attempt($credentials)) {

         RateLimiter::clear($key);
        $request->session()->regenerate();
       
        if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
       }
        return redirect()->route('home.index');
    }

        RateLimiter::hit($key, 60);

    return back()->withErrors([
        'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
    ]);
    }
}
