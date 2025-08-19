<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function login(Request $request)
    {
        $userInput = $request->validate([
            'login_email' => 'required',
            'login_password' => 'required',
        ]);

        if (auth()->guard('web')->attempt(['email' => $userInput['login_email'], 'password' => $userInput['login_password']])) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['name' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        auth()->guard('web')->logout();
        return redirect('/');
    }

    public function register(Request $request){
        $userInput = $request->validate([
            'name' => ['required', 'min:6', 'max:20', 'alpha_dash', 'unique:users,name'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[0-9])(?=.*[\W_]).+$/'
            ],
        ]);

        $userInput['password'] = bcrypt($userInput['password']); 
        $user = User::create($userInput);
        auth()->guard('web')->login($user);

        return redirect('/');
    }
}
