<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function authenticate(Request $request) {
        // Validate input
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Q2: Simple hardcoded check
        if($credentials['username'] == 'admin' && $credentials['password'] == '123') {
            session(['user_type' => 'admin']); // Log them in as admin
            return redirect('/admin/dashboard');
        }

        return back()->withErrors(['message' => 'Invalid Login Details']);
    }
}