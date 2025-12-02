<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{
    public function login(LoginRequest $request){
        
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
                 if(Auth::user()->role == 'admin'){
                    return redirect()->route('admin.dashboard');
                 }elseif(Auth::user()->role == 'user'){
                    return redirect()->route('user.dashboard');
                 }
        }
    }
}
