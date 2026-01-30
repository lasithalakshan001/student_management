<nav style="background: linear-gradient(to right, #008080, #006666); padding: 18px 30px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    
    <a href="/" style="color: white; font-family: 'Verdana', sans-serif; font-size: 20px; font-weight: bold; text-decoration: none; letter-spacing: 1px;">
        🎓 SmartUni
    </a>

    <div style="display: flex; gap: 20px; align-items: center;">
        
        <a href="/add-student" style="color: #e0f2f1; text-decoration: none; font-family: 'Segoe UI', sans-serif; font-size: 15px;">+ Register Student</a>
        <a href="/students" style="color: #e0f2f1; text-decoration: none; font-family: 'Segoe UI', sans-serif; font-size: 15px;">Student List</a>
        <a href="/users" style="color: #e0f2f1; text-decoration: none; font-family: 'Segoe UI', sans-serif; font-size: 15px;">System Users</a>

        @auth
            @if(Auth::user()->user_type === 'admin')
                <a href="{{ route('courses.index') }}" style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; color: white; text-decoration: none; font-weight: bold;">
                    ⚙️ Manage Courses
                </a>
            @endif

            @if(Auth::user()->user_type === 'student')
                <span style="color: white; font-weight: bold;">Student Portal</span>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="background: white; color: #008080; border: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; cursor: pointer;">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" style="background: white; color: #008080; padding: 8px 20px; border-radius: 4px; text-decoration: none; font-weight: bold;">Login</a>
        @endauth
    </div>
</nav>