<?php

namespace App\Http\Controllers;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class RegisterController extends Controller

{
    //
    public function register(): View {

        return view('auth.register');
    }
    public function store(Request $request): RedirectResponse{
        $validatedData = $request->validate([
            'name'=>'required|string|max:255',
            'email'=> 'required|string|email|max:255|unique:users',
            'password'=>'required|string|min:8|confirmed',
        ]);
        $validatedData['password'] = Hash::make($validatedData['password']);


        $user = User::create($validatedData);
    Auth::login($user);
        return redirect()->route('home')->with('success', 'Registration successful. You can now log in.');
    }
}
