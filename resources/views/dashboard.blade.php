<!DOCTYPE html>
<html>
<head>
    <title>My Dashboard</title>
    <style>
        body { font-family: 'Verdana', sans-serif; background-color: #eef2f3; margin: 0; }
        .status-card { 
            width: 400px; margin: 100px auto; background: white; 
            padding: 40px; border-radius: 10px; text-align: center;
            border-top: 5px solid #008080;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="status-card">
        <div style="font-size: 50px; margin-bottom: 20px;">🎓</div>
        <h2 style="color: #333; margin: 0;">Welcome Back!</h2>
        <p style="color: #666; margin-top: 10px;">{{ Auth::user()->name }}</p>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <span style="background: #e0f2f1; color: #008080; padding: 5px 15px; border-radius: 15px; font-size: 14px;">Active Student Account</span>
    </div>
</body>
</html>