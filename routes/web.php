<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES (Everyone can see these)
// ==========================================
Route::get('/', function () { return view('welcome'); });


// ==========================================
// 2. AUTHENTICATED ROUTES (Must be Logged In)
// ==========================================
Route::middleware('auth')->group(function () {

    // Dashboard (Visible to Students AND Admins)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (Required by Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================================
    // 3. ADMIN ONLY ROUTES (Must be 'admin')
    // ==========================================
    Route::middleware('admin')->group(function () {
        
        // --- Q4: Course Management ---
        Route::resource('courses', CourseController::class);
        
        // --- Q1: Student Module (Now Protected) ---
        Route::get('/add-student', [StudentController::class, 'create']);
        Route::post('/students/store', [StudentController::class, 'store']);
        Route::get('/students', [StudentController::class, 'index']);

        // --- Q3: User List (Now Protected) ---
        Route::get('/users', [UserLoginController::class, 'index']);

        // --- Admin Dashboard ---
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });

});

// Load Breeze Authentication Routes
require __DIR__.'/auth.php';