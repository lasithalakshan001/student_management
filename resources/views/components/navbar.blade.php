<nav style="background-color: #333; padding: 15px; color: white; overflow: hidden; margin-bottom: 20px;">
    
    @auth
        @if(Auth::user()->user_type === 'student')
            <span style="font-weight: bold; font-size: 18px;">Student Dashboard</span>
            
            <form method="POST" action="{{ route('logout') }}" style="float: right; margin: 0;">
                @csrf
                <button type="submit" style="background: red; color: white; border: none; padding: 5px 15px; cursor: pointer; border-radius: 3px;">Logout</button>
            </form>

        @else
            <a href="/" style="color: white; margin-right: 20px; text-decoration: none; font-weight: bold;">Home</a>
            <a href="/add-student" style="color: white; margin-right: 20px; text-decoration: none;">Add Student</a>
            <a href="/students" style="color: white; margin-right: 20px; text-decoration: none;">View Students</a>
            <a href="/users" style="color: white; margin-right: 20px; text-decoration: none;">User List</a>

            <a href="{{ route('courses.index') }}" style="color: yellow; margin-right: 20px; text-decoration: none; font-weight: bold;">[ Manage Courses ]</a>
            
            <form method="POST" action="{{ route('logout') }}" style="display: inline; float: right;">
                @csrf
                <button type="submit" style="cursor: pointer;">Logout (Admin)</button>
            </form>
        @endif

    @else
        <a href="/" style="color: white; margin-right: 20px; text-decoration: none; font-weight: bold;">Home</a>
        <a href="/add-student" style="color: white; margin-right: 20px; text-decoration: none;">Add Student</a>
        <a href="/students" style="color: white; margin-right: 20px; text-decoration: none;">View Students</a>
        <a href="/users" style="color: white; margin-right: 20px; text-decoration: none;">User List</a>
        
        <a href="{{ route('login') }}" style="color: white; float: right; text-decoration: none;">Login</a>
    @endauth

</nav>