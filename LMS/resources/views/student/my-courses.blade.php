@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">My Learning</h1>
        <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-900 font-medium whitespace-nowrap">Browse More Courses &rarr;</a>
    </div>

    @if($courses->count() > 0)
        <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
            @foreach($courses as $course)
                <div class="group relative bg-white border border-gray-200 rounded-lg shadow-sm flex flex-col overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="aspect-w-3 aspect-h-2 bg-gray-200">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="object-cover h-48 w-full">
                        @else
                            <div class="flex items-center justify-center h-48 w-full bg-indigo-100 text-indigo-400">
                                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                            {{ $course->title }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">By {{ $course->instructor->name }}</p>
                        <div class="flex-1"></div>
                        <a href="{{ route('courses.show', $course) }}" class="mt-4 block w-full text-center rounded-md border border-transparent bg-indigo-50 py-2 px-4 text-sm font-medium text-indigo-700 shadow-sm hover:bg-indigo-100">Contine Learning</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No enrolled courses</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by finding a course you're interested in.</p>
            <div class="mt-6">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
                    Browse Courses
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
