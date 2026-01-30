<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 300px; padding: 5px; }
        button { padding: 8px 15px; background-color: green; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <x-navbar />

    <h2>Add New Course</h2>
    
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Course Name:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Course Code:</label>
            <input type="text" name="code" required>
        </div>

        <div class="form-group">
            <label>Credits:</label>
            <input type="number" name="credits" required>
        </div>
        
        <button type="submit">Save Course</button>
        <a href="{{ route('courses.index') }}" style="margin-left: 10px;">Cancel</a>
    </form>
</body>
</html>