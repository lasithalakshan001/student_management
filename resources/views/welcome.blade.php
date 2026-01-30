<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        body { 
            font-family: sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f9f9f9; 
            text-align: center; 
        }
        .container { 
            margin-top: 100px; 
            padding: 20px; 
        }
        h1 { 
            color: #333; 
            font-size: 40px; 
            margin-bottom: 10px; 
        }
        h3 { 
            color: #666; 
            font-weight: normal; 
            font-size: 24px; 
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <x-navbar />

    <div class="container">
        <h1>Student Management System</h1>
        <h3>Faculty of Technology</h3>
        
        <p style="margin-top: 20px; color: gray;">
            Welcome to the university portal.
        </p>

        @guest
            <a href="/login" class="btn">Login to System</a>
        @endguest
    </div>

</body>
</html>