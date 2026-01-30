<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <x-navbar />

    <div style="width: 80%; margin: auto; padding-top: 50px;">
        <h1>Student Dashboard</h1>
        <p>You are logged in!</p>
        
        <div style="margin-top: 20px; padding: 20px; border: 1px solid #ddd;">
            <h3>Your Status</h3>
            <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Role:</strong> {{ Auth::user()->user_type }}</p>
        </div>
    </div>
</body>
</html>