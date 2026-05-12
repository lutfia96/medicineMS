<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    
public function showError(Request $request)
{
    $request->validate([
    'name' => 'required',
    'email' => 'required',
    'phone' => 'required',
    'address' => 'nullable',
]);
    return 'Form submission failed. Please check your input and try again.';
}



public function register(Request $request)
{
    $incomingData = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => ['required', 'min:8'],
        'address' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:255',
        'state' => 'nullable|string|max:255',
        'zip' => 'nullable|string|max:10',

    ]);  
    
    $incomingData['password'] = bcrypt($incomingData['password']); 
   $user = User::create($incomingData);
   auth()->login($user);

        return redirect('/login')->with('success', 'Registration successful! Welcome to the Medicine Management System.');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        //  dd($credentials);
        if (auth()->attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request-> session()->regenerate();
            return redirect('/')->with('success', 'Login successful! Welcome back to the Medicine Management System.');
        } else {
            return back()->withErrors(['email' => 'Invalid credentials. Please try again.']);
        }
    }   
}
