<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class authController extends Controller
{
    public function login(LoginRequest $request)
    {
        // return $request;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif (Auth::user()->role == 'user') {
                return redirect()->route('user.dashboard');
            }
        }


    }

    public function register(RegisterRequest $request)
    {
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $saved = $user->save();
        if ($saved) {
            Auth::login($user);
            return redirect()->route('user.dashboard');
        }

        return back()->withErrors(['register' => 'Something went wrong']);
    }

    public function logout(Request $request){
        Auth::logout();
        return redirect()->route('login');
    }
}
