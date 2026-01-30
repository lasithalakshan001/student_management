<!DOCTYPE html>
<html>
<head><title>User List</title></head>
<body>
    <x-navbar />
    <div style="width: 80%; margin: auto; font-family: sans-serif; padding-top: 20px;">
        <h2>System Users (Database - Q3)</h2>
        
        <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
            <tr style="background: #eee;">
                <th>ID</th><th>Username</th><th>Email</th><th>User Type</th>
            </tr>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span style="color: {{ $user->user_type == 'admin' ? 'red' : 'green' }}">
                        {{ ucfirst($user->user_type) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>