<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function ShowRegister(){
        return view('Auth.register');
    }

    public function register(RegisterFormRequest $request){
         $user = User::create([
            'name' => $request->name,
            'email' =>$request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

         return redirect()->route('home.index')->with('success', 'تم إنشاء الحساب بنجاح');
}
}
