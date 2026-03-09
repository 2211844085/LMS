@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">Explore Our Courses</h1>
        <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">Enhance your skills with our expert-led courses.</p>
    </div>

    <!-- Filter -->
    <div class="mb-8 flex justify-center">
        <form method="GET" action="{{ route('home') }}" class="flex items-center space-x-4">
            <select name="category" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Filter</button>
        </form>
    </div>

    <!-- Course Grid -->
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
            @foreach($courses as $course)
                <div class="group relative bg-white border border-gray-200 rounded-lg shadow-sm flex flex-col overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="aspect-w-3 aspect-h-2 bg-gray-200">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="object-cover h-48 w-full group-hover:opacity-75 transition-opacity duration-300">
                        @else
                            <div class="flex items-center justify-center h-48 w-full bg-indigo-100 text-indigo-400">
                                <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-1">
                            <a href="{{ route('courses.show', $course) }}">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                {{ $course->title }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $course->category->name }}</p>
                        <div class="flex-1"></div>
                        <div class="flex items-center justify-between mt-auto">
                            <p class="text-sm font-medium text-indigo-600">${{ number_format($course->price, 2) }}</p>
                            <p class="text-xs text-gray-400">By {{ $course->instructor->name }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <h3 class="mt-2 text-sm font-medium text-gray-900">No courses found</h3>
            <p class="mt-1 text-sm text-gray-500">Check back later for new content.</p>
        </div>
    @endif
</div>
@endsection
