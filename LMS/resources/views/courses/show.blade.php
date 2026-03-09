@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-2xl leading-6 font-bold text-gray-900">{{ $course->title }}</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Category: {{ $course->category->name }} | Instructor: {{ $course->instructor->name }}</p>
            </div>
            
            @if(!$isEnrolled && !$isInstructor && auth()->check() && auth()->user()->role === 'student')
                <form action="{{ route('courses.enroll', $course) }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Enroll Now (${{ number_format($course->price, 2) }})
                    </button>
                </form>
            @elseif(!auth()->check())
                <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Log in to Enroll
                </a>
            @elseif($isEnrolled)
                <span class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-green-700 bg-green-100">
                    You are Enrolled
                </span>
            @elseif($isInstructor)
                <a href="{{ route('instructor.courses.edit', $course) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gray-700 bg-gray-100 hover:bg-gray-200">
                    Edit Course
                </a>
            @endif
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Course Info -->
                <div class="w-full md:w-2/3">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">About this course</h4>
                    <div class="text-gray-700 prose max-w-none">
                        {{ $course->description }}
                    </div>
                </div>
                
                <!-- Lessons Map -->
                <div class="w-full md:w-1/3 bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Course Content</h4>
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($course->lessons()->orderBy('order')->get() as $index => $lesson)
                            <li class="py-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm mr-3">{{ $index + 1 }}</span>
                                    <p class="text-sm font-medium text-gray-900">{{ $lesson->title }}</p>
                                </div>
                                @if($isEnrolled || $isInstructor || (auth()->check() && auth()->user()->role === 'admin'))
                                    <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium whitespace-nowrap ml-4">View</a>
                                @else
                                    <svg class="h-5 w-5 text-gray-400 ml-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </li>
                        @empty
                            <li class="py-4 text-sm text-gray-500 text-center">No lessons available yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
