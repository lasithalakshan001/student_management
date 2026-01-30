<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // <--- CHANGED: Now using the real 'User' model

class UserLoginController extends Controller
{
    public function index()
    {
        // Fetch all users from the real 'users' table
        $users = User::all();

        // Send them to the view
        return view('users.index', compact('users'));
    }
}