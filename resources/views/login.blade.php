<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <x-navbar />
    <div style="width: 300px; margin: 50px auto; text-align: center;">
        <h2>Login</h2>
        
        @if($errors->any())
            <div style="color: red; margin-bottom: 10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <p>Username: <br><input type="text" name="username" required></p>
            <p>Password: <br><input type="password" name="password" required></p>
            <button type="submit">Login</button>
        </form>
        
        <p style="font-size: small;">(Hint: admin / 123)</p>
    </div>
</body>
</html>