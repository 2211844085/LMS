@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold leading-7 text-gray-900">Edit Lesson: {{ $lesson->title }}</h2>
        <a href="{{ route('instructor.courses.edit', $course) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Back to Course</a>
    </div>

    <form action="{{ route('instructor.courses.lessons.update', [$course, $lesson]) }}" method="POST" class="bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Lesson Title</label>
                <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required value="{{ old('title', $lesson->title) }}">
            </div>

            <div>
                <label for="order" class="block text-sm font-medium text-gray-700">Order (Sequence)</label>
                <input type="number" name="order" id="order" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required value="{{ old('order', $lesson->order) }}">
            </div>

            <div>
                <label for="external_link" class="block text-sm font-medium text-gray-700">External Video Link URL (YouTube/Vimeo)</label>
                <input type="url" name="external_link" id="external_link" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('external_link', $lesson->external_link) }}">
                <p class="mt-2 text-sm text-gray-500">Optional. Only URLs are supported.</p>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700">Text Content / Notes</label>
                <textarea id="content" name="content" rows="10" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>{{ old('content', $lesson->content) }}</textarea>
            </div>
        </div>

        <div class="mt-8 pt-5 text-right border-t border-gray-200">
            <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">Update Lesson</button>
        </div>
    </form>
</div>
@endsection
