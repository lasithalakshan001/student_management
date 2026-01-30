<!DOCTYPE html>
<html>
<head>
    <title>University Portal</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; margin: 0; }
        .hero-section {
            background: white;
            width: 60%;
            margin: 80px auto;
            padding: 50px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border-top: 5px solid #008080;
        }
        h1 { color: #2d3436; margin-bottom: 10px; font-size: 2.5rem; }
        p { color: #636e72; font-size: 1.1rem; line-height: 1.6; }
        .btn-primary {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background-color: #008080;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-primary:hover { background-color: #006666; transform: translateY(-2px); }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="hero-section">
        <h1>Faculty of Technology</h1>
        <p>Welcome to the official <strong>Student Management System (SMS)</strong>.</p>
        <p>Manage courses, view students, and handle registrations efficiently.</p>
        
        @guest
            <a href="/login" class="btn-primary">Access Portal &rarr;</a>
        @else
            <p style="color: #008080; font-weight: bold; margin-top: 20px;">You are currently logged in.</p>
        @endguest
    </div>
</body>
</html>