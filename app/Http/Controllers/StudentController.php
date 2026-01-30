<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Load the registration form
    public function create()
    {
        return view('students.create');
    }

    // Handle form submission (Store in Session)
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|numeric',
            'degree' => 'required'
        ]);

        // Get existing students from session, add new one, save back to session
        $students = session()->get('students', []);
        $students[] = $validated;
        session()->put('students', $students);

        return redirect('/students')->with('success', 'Student added successfully!');
    }

    // Display the list of students
    public function index()
    {
        $students = session()->get('students', []);
        return view('students.index', compact('students'));
    }
}