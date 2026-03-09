<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'catalog'])->name('home');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard Hub
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Student Routes
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::get('/my-courses', [EnrollmentController::class, 'index'])->name('my-courses');
    Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

    // Instructor Routes
    Route::middleware('role:instructor')->prefix('instructor')->name('instructor.')->group(function () {
        Route::resource('courses', CourseController::class)->except(['show']);
        Route::resource('courses.lessons', LessonController::class)->except(['show', 'index']);
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            $categories = Category::all();
            $courses = \App\Models\Course::with('instructor')->get();
            $users = \App\Models\User::all();
            return view('admin.index', compact('categories', 'courses', 'users'));
        })->name('index');
        
        Route::post('/categories', function (\Illuminate\Http\Request $request) {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories',
                'slug' => 'required|string|max:255|unique:categories',
            ]);
            Category::create($validated);
            return back()->with('success', 'Category created successfully');
        })->name('categories.store');
        
        Route::delete('/categories/{category}', function (Category $category) {
            $category->delete();
            return back()->with('success', 'Category deleted successfully');
        })->name('categories.destroy');
    });
});

require __DIR__.'/auth.php';