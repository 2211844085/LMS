<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->enrolledCourses()->with('instructor')->get();
        return view('student.my-courses', compact('courses'));
    }

    public function store(Request $request, Course $course)
    {
        $user = $request->user();

        // Check if already enrolled
        if ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        // Attach course to user pivot
        $user->enrolledCourses()->attach($course->id);

        return redirect()->route('courses.show', $course)->with('success', 'Successfully enrolled in the course!');
    }
}
