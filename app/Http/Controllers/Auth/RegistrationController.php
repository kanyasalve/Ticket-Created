<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

 public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:user,admin',
        'password' => 'required|min:6|confirmed'
    ],[
        'name.required' => 'Name is required',
        'email.required' => 'Email is required',
        'email.email' => 'Enter valid email address',
        'email.unique' => 'Email already exists',
        'role.required' => 'Please select role',
        'password.required' => 'Password is required',
        'password.min' => 'Password must be at least 6 characters',
        'password.confirmed' => 'Password confirmation does not match'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role
    ]);

    Auth::login($user);
    if ($user->role == 'admin') {
        return redirect()->route('admin.tickets');
    }
    return redirect()->route('user.tickets');
}

}