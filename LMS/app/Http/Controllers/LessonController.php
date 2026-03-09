<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // Public/Student: View Lesson
    public function show(Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) abort(404);

        $user = auth()->user();
        $canView = false;
        
        if ($user->role === 'admin') {
            $canView = true;
        } elseif ($user->role === 'instructor' && $course->user_id === $user->id) {
            $canView = true;
        } elseif ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            $canView = true;
        }

        if (!$canView) {
            return redirect()->route('courses.show', $course)->with('error', 'You must enroll to view lessons.');
        }

        return view('lessons.show', compact('course', 'lesson'));
    }

    // Instructor: list lessons for a course
    public function create(Course $course)
    {
        if ($course->user_id !== auth()->id()) abort(403);
        return view('instructor.lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if ($course->user_id !== auth()->id()) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'external_link' => 'nullable|url|max:255',
            'order' => 'required|integer|min:0',
        ]);

        $course->lessons()->create($validated);

        return redirect()->route('instructor.courses.edit', $course)->with('success', 'Lesson added successfully.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        if ($course->user_id !== auth()->id()) abort(403);
        if ($lesson->course_id !== $course->id) abort(404);
        
        return view('instructor.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        if ($course->user_id !== auth()->id()) abort(403);
        if ($lesson->course_id !== $course->id) abort(404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'external_link' => 'nullable|url|max:255',
            'order' => 'required|integer|min:0',
        ]);

        $lesson->update($validated);

        return redirect()->route('instructor.courses.edit', $course)->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        if ($course->user_id !== auth()->id()) abort(403);
        if ($lesson->course_id !== $course->id) abort(404);

        $lesson->delete();

        return redirect()->route('instructor.courses.edit', $course)->with('success', 'Lesson deleted successfully.');
    }
}
