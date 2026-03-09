@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Edit Course: {{ $course->title }}</h2>
            <a href="{{ route('instructor.courses.index') }}" class="text-indigo-600 hover:text-indigo-900 flex items-center mt-2 text-sm font-medium">
                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0 space-x-3">
            <form action="{{ route('instructor.courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this course? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Delete Course</button>
            </form>
            <a href="{{ route('courses.show', $course) }}" target="_blank" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">View as Student</a>
        </div>
    </div>

    <!-- Course Info Form -->
    <form action="{{ route('instructor.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-sm border border-gray-200 mb-8 mt-4">
        @csrf
        @method('PUT')
        
        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-6">Course Information</h3>

        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
            <div class="sm:col-span-4">
                <label for="title" class="block text-sm font-medium text-gray-700">Course Title</label>
                <div class="mt-1">
                    <input type="text" name="title" id="title" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required value="{{ old('title', $course->title) }}">
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                <div class="mt-1">
                    <select name="category_id" id="category_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $course->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="price" class="block text-sm font-medium text-gray-700">Price ($)</label>
                <div class="mt-1">
                    <input type="number" step="0.01" min="0" name="price" id="price" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('price', $course->price) }}">
                </div>
            </div>

            <div class="sm:col-span-6">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <div class="mt-1">
                    <textarea id="description" name="description" rows="5" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>{{ old('description', $course->description) }}</textarea>
                </div>
            </div>

            <div class="sm:col-span-6">
                <label class="block text-sm font-medium text-gray-700">Course Thumbnail</label>
                <div class="mt-2 flex items-center space-x-4">
                    @if($course->thumbnail)
                        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="Thumbnail" class="h-20 w-32 object-cover rounded shadow-sm border border-gray-200">
                    @endif
                    <div class="flex-1 rounded-md border-2 border-dashed border-gray-300 px-6 pt-5 pb-6">
                        <div class="space-y-1 text-center">
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="thumbnail" class="relative cursor-pointer rounded-md bg-white font-medium text-indigo-600 focus-within:outline-none hover:text-indigo-500">
                                    <span>Upload new image</span>
                                    <input id="thumbnail" name="thumbnail" type="file" class="sr-only" accept="image/*">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB (Optional)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-5 border-t border-gray-200 flex justify-end">
            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">Update Information</button>
        </div>
    </form>

    <!-- Lessons Management -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center border-b border-gray-200">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Course Lessons</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Manage the content for your course.</p>
            </div>
            <a href="{{ route('instructor.courses.lessons.create', $course) }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                + Add Lesson
            </a>
        </div>
        
        @if($course->lessons->count() > 0)
            <ul role="list" class="divide-y divide-gray-200">
                @foreach($course->lessons()->orderBy('order')->get() as $lesson)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 flex items-center justify-between">
                        <div class="flex-1 pr-4">
                            <p class="text-sm font-medium text-gray-900 truncate">
                                <span class="text-gray-500 mr-2">#{{ $lesson->order }}:</span> {{ $lesson->title }}
                            </p>
                            @if($lesson->external_link)
                                <p class="text-xs text-gray-500 mt-1 flex items-center">
                                    <svg class="h-4 w-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    Includes Video Link
                                </p>
                            @endif
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('instructor.courses.lessons.edit', [$course, $lesson]) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50">
                                Edit
                            </a>
                            <form action="{{ route('instructor.courses.lessons.destroy', [$course, $lesson]) }}" method="POST" onsubmit="return confirm('Delete this lesson?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent shadow-sm text-xs font-medium rounded text-white bg-red-600 hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="p-8 text-center text-gray-500 text-sm">
                No lessons added yet.
            </div>
        @endif
    </div>
</div>
@endsection
