<!DOCTYPE html>
<html>
<head><title>Student List</title></head>
<body>
    <x-navbar />
    <div style="width: 80%; margin: auto; font-family: sans-serif;">
        <h2>Submitted Students</h2>
        <x-alert />

        <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #eee;">
                    <th>Name</th><th>Email</th><th>Age</th><th>Degree</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $student['name'] }}</td>
                    <td>{{ $student['email'] }}</td>
                    <td>{{ $student['age'] }}</td>
                    <td>{{ $student['degree'] }}</td>
                </tr>
                @empty
                <tr><td colspan="4">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>