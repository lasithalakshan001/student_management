<!DOCTYPE html>
<html>
<head>
    <title>New Course</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; }
        .form-card { width: 400px; margin: 60px auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        h3 { color: #333; text-align: center; margin-bottom: 30px; letter-spacing: 1px; }
        
        .input-group { margin-bottom: 25px; }
        label { display: block; color: #7f8c8d; font-size: 13px; margin-bottom: 5px; text-transform: uppercase; }
        input { width: 100%; padding: 10px 0; border: none; border-bottom: 2px solid #ddd; outline: none; transition: 0.3s; font-size: 16px; color: #333; }
        input:focus { border-bottom-color: #008080; }
        
        .btn-save { width: 100%; padding: 12px; background: #008080; color: white; border: none; border-radius: 25px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        .btn-save:hover { background: #006666; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #999; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <x-navbar />
    
    <div class="form-card">
        <h3>Create New Module</h3>
        
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            
            <div class="input-group">
                <label>Course Title</label>
                <input type="text" name="name" required placeholder="Ex: Network Security">
            </div>

            <div class="input-group">
                <label>Module Code</label>
                <input type="text" name="code" required placeholder="Ex: ICT-2002">
            </div>

            <div class="input-group">
                <label>Credit Value</label>
                <input type="number" name="credits" required placeholder="Ex: 3">
            </div>
            
            <button type="submit" class="btn-save">Save Record</button>
            <a href="{{ route('courses.index') }}" class="back-link">Cancel & Return</a>
        </form>
    </div>
</body>
</html> 