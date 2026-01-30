<!DOCTYPE html>
<html>
<head>
    <title>Course List</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; }
        .container { width: 90%; max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f1f1f1; padding-bottom: 15px; }
        h2 { color: #444; margin: 0; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { text-align: left; padding: 15px; color: #666; font-size: 14px; border-bottom: 2px solid #008080; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        
        .btn { padding: 6px 15px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: 500; border: 1px solid transparent; }
        .btn-new { background-color: #008080; color: white; }
        .btn-edit { border-color: #008080; color: #008080; background: white; }
        .btn-edit:hover { background: #008080; color: white; }
        .btn-del { border-color: #e74c3c; color: #e74c3c; background: white; cursor: pointer; }
        .btn-del:hover { background: #e74c3c; color: white; }
    </style>
</head>
<body>
    <x-navbar />
    <div class="container">
        <div class="header">
            <h2>Course Directory</h2>
            <a href="{{ route('courses.create') }}" class="btn btn-new">+ New Entry</a>
        </div>

        <form action="{{ route('courses.index') }}" method="GET" style="margin-bottom: 20px; background: #f9f9f9; padding: 10px; border-radius: 5px;">
            <input type="text" name="search" placeholder="Find by Code or Name..." value="{{ request('search') }}" style="padding: 8px; width: 300px; border: 1px solid #ddd; border-radius: 4px;">
            <button type="submit" class="btn btn-new" style="border:none; cursor: pointer;">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Module Code</th>
                    <th>Module Name</th>
                    <th>Credits</th>
                    <th>Controls</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                <tr>
                    <td>#{{ $course->id }}</td>
                    <td style="font-weight: bold; color: #008080;">{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->credits }}</td>
                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-del" onclick="return confirm('Remove this course?')">Remove</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #999;">No records found in database.</td></tr>
                @endforelse
            </tbody>
        </table>
        <br>
        {{ $courses->links() }}
    </div>
</body>
</html>