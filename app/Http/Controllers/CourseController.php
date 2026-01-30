<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display courses with Search & Pagination
    public function index(Request $request)
    {
        $query = Course::query();

        // Search functionality (Q4-vi)
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        // Pagination (Q4-v)
        $courses = $query->paginate(5);

        return view('courses.index', compact('courses'));
    }

    // Show form to create a new course
    public function create()
    {
        return view('courses.create');
    }

    // Store the new course in database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:courses',
            'credits' => 'required|integer'
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')->with('success', 'Course Created Successfully');
    }

    // Show form to edit an existing course
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Update the course in database
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'credits' => 'required|integer'
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')->with('success', 'Course Updated Successfully');
    }

    // Delete the course
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course Deleted Successfully');
    }
}