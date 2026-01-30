<!DOCTYPE html>
<html>
<head>
    <title>Course Management</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; } /* Light gray header */
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; font-size: 14px; }
        .btn-blue { background-color: blue; }
        .btn-red { background-color: red; border: none; cursor: pointer; }
        .btn-green { background-color: green; }
    </style>
</head>
<body>
    <x-navbar />

    <h2>Course Management System</h2>

    <div style="margin-bottom: 15px;">
        <form action="{{ route('courses.index') }}" method="GET" style="display: inline;">
            <input type="text" name="search" placeholder="Search course..." value="{{ request('search') }}" style="padding: 5px;">
            <button type="submit">Search</button>
        </form>

        <a href="{{ route('courses.create') }}" class="btn btn-green" style="float: right;">+ Add Course</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Course Name</th>
                <th>Credits</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->credits }}</td>
                <td>
                    <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-blue">Edit</a>
                    
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-red" onclick="return confirm('Delete this course?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No courses found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    {{ $courses->links() }}
</body>
</html>