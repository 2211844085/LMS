@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-4">
        <a href="{{ route('courses.show', $course) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center text-sm font-medium">
            <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Course
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-2xl leading-6 font-bold text-gray-900">{{ $lesson->title }}</h3>
            <p class="mt-1 text-sm text-gray-500">Course: {{ $course->title }}</p>
        </div>
        
        <div class="px-4 py-5 sm:p-6">
            @if($lesson->external_link)
                @php
                    // Helper to convert youtube links to embed
                    $embedUrl = $lesson->external_link;
                    if(str_contains($embedUrl, 'youtube.com/watch?v=')) {
                        $embedUrl = str_replace('watch?v=', 'embed/', $embedUrl);
                    } elseif(str_contains($embedUrl, 'youtu.be/')) {
                        $embedUrl = str_replace('youtu.be/', 'youtube.com/embed/', $embedUrl);
                    }
                @endphp
                <div class="aspect-w-16 aspect-h-9 mb-8 bg-black rounded-lg overflow-hidden flex justify-center">
                    <iframe src="{{ $embedUrl }}" class="w-full" style="min-height: 500px;" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            @endif

            <div class="prose max-w-none text-gray-800">
                {!! nl2br(e($lesson->content)) !!}
            </div>
        </div>
        
        <div class="border-t border-gray-200 px-4 py-4 sm:px-6 flex justify-between bg-gray-50 items-center">
            @php
                $previousLesson = $course->lessons()->where('order', '<', $lesson->order)->orderBy('order', 'desc')->first();
                $nextLesson = $course->lessons()->where('order', '>', $lesson->order)->orderBy('order', 'asc')->first();
            @endphp
            
            @if($previousLesson)
                <a href="{{ route('lessons.show', [$course, $previousLesson]) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    &larr; Previous Lesson
                </a>
            @else
                <div></div>
            @endif

            @if($nextLesson)
                <a href="{{ route('lessons.show', [$course, $nextLesson]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    Next Lesson &rarr;
                </a>
            @else
                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                    Complete Course
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
