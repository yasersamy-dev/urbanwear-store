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

        if(RateLimiter::tooManyAttempts($key, 3)){
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "Too many login attempts. Please try again in {$seconds} seconds."]);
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

        RateLimiter::hit($key, 120);

    return back()
     ->withInput($request->only('email'))
     ->withErrors([
           'email' => 'The email address or password is incorrect.',
    ]);
    }
}
