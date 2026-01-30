<!DOCTYPE html>
<html>
<head><title>Edit Course</title></head>
<body>
    <x-navbar />
    <div style="width: 50%; margin: auto; padding-top: 20px;">
        <h2>Edit Course</h2>
        
        <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <p>Course Name: <br><input type="text" name="name" value="{{ $course->name }}" required style="width: 100%;"></p>
            <p>Course Code: <br><input type="text" name="code" value="{{ $course->code }}" required style="width: 100%;"></p>
            <p>Credits: <br><input type="number" name="credits" value="{{ $course->credits }}" required style="width: 100%;"></p>
            
            <button type="submit" style="padding: 10px 20px; background: blue; color: white; border: none;">Update Course</button>
            <a href="{{ route('courses.index') }}" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>