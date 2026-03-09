<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Public catalog
    public function catalog(Request $request)
    {
        $query = Course::with('instructor', 'category');
        
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        $courses = $query->paginate(12);
        $categories = Category::all();
        
        return view('courses.catalog', compact('courses', 'categories'));
    }

    // Public course details
    public function show(Course $course)
    {
        $course->load('instructor', 'lessons', 'category');
        
        $isEnrolled = false;
        $isInstructor = false;
        
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === 'instructor' && $course->user_id === $user->id) {
                $isInstructor = true;
            } elseif ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
                $isEnrolled = true;
            }
        }
        
        return view('courses.show', compact('course', 'isEnrolled', 'isInstructor'));
    }

    // Instructor: list their courses
    public function index()
    {
        $courses = Course::where('user_id', auth()->id())->with('category')->get();
        return view('instructor.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('instructor.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $validated['user_id'] = auth()->id();
        $validated['price'] = $validated['price'] ?? 0;

        Course::create($validated);

        return redirect()->route('instructor.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        if ($course->user_id !== auth()->id()) abort(403);
        $categories = Category::all();
        return view('instructor.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        if ($course->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $validated['price'] = $validated['price'] ?? 0;
        $course->update($validated);

        return redirect()->route('instructor.courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        if ($course->user_id !== auth()->id()) abort(403);

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();
        return redirect()->route('instructor.courses.index')->with('success', 'Course deleted successfully.');
    }
}
