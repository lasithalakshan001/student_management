<!DOCTYPE html>
<html>
<head><title>Register Student</title></head>
<body>
    <x-navbar />
    <div style="width: 50%; margin: auto; font-family: sans-serif;">
        <h2>Register Student</h2>
        <x-alert />

        <form action="/students/store" method="POST">
            @csrf
            <p>Name: <br><input type="text" name="name" required></p>
            <p>Email: <br><input type="email" name="email" required></p>
            <p>Age: <br><input type="number" name="age" required></p>
            <p>Degree: <br><input type="text" name="degree" required></p>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>