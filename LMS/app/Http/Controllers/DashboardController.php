<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        } elseif ($user->role === 'instructor') {
            return redirect()->route('instructor.courses.index');
        }

        // Student dashboard / my-courses
        return redirect()->route('my-courses');
    }
}
