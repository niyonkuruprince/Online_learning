@extends('layouts.student')

@section('page-title', 'Learning Materials')
@section('title', 'Materials')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Learning Materials</h2>
            <p class="text-gray-500 text-sm mt-1">Browse e-books, documents, and resources to supplement your learning</p>
        </div>
    </div>

    <!-- Filter by Course -->
    @if($courses->isNotEmpty())
    <div class="mb-6">
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('student.materials') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-150
                      {{ !isset($selectedCourse) ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                All Materials
            </a>
            @foreach($courses as $course)
            <a href="{{ route('student.materials.course', $course) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-150
                      {{ isset($selectedCourse) && $selectedCourse->id === $course->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $course->title }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if($materials->isEmpty())
        <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253\"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No Materials Available</h3>
            <p class="text-gray-500">Check back later for new learning resources.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($materials as $material)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-200 group">
                <div class="p-6">
                    <!-- Type Badge -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full
                            {{ $material->type === 'pdf' ? 'bg-red-100 text-red-700' : ($material->type === 'video' ? 'bg-purple-100 text-purple-700' : ($material->type === 'link' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700')) }}">
                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($material->type === 'pdf')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                @elseif($material->type === 'video')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                @elseif($material->type === 'link')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                @endif
                            </svg>
                            {{ ucfirst($material->type) }}
                        </span>
                        @if($material->course)
                            <span class="text-xs text-gray-400">{{ $material->course->title }}</span>
                        @endif
                    </div>

                    <!-- Icon -->
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4
                        {{ $material->type === 'pdf' ? 'bg-red-50' : ($material->type === 'video' ? 'bg-purple-50' : ($material->type === 'link' ? 'bg-green-50' : 'bg-blue-50')) }}">
                        <svg class="w-7 h-7 {{ $material->type === 'pdf' ? 'text-red-500' : ($material->type === 'video' ? 'text-purple-500' : ($material->type === 'link' ? 'text-green-500' : 'text-blue-500')) }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($material->type === 'pdf')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6M9 17h6M9 9h1"/>
                            @elseif($material->type === 'video')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @elseif($material->type === 'link')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            @endif
                        </svg>
                    </div>

                    <!-- Content -->
                    <h3 class="font-semibold text-gray-800 mb-1 group-hover:text-blue-600 transition-colors duration-150">{{ $material->title }}</h3>
                    @if($material->description)
                        <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $material->description }}</p>
                    @endif

                    <!-- Author & Action -->
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-400">
                            @if($material->author)
                                By {{ $material->author }}
                            @else
                                {{ $material->created_at->format('M d, Y') }}
                            @endif
                        </span>
                        @if($material->file_path)
                            <a href="{{ $material->file_path }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg
                                      {{ $material->type === 'pdf' ? 'bg-red-50 text-red-600 hover:bg-red-100' : ($material->type === 'video' ? 'bg-purple-50 text-purple-600 hover:bg-purple-100' : ($material->type === 'link' ? 'bg-green-50 text-green-600 hover:bg-green-100' : 'bg-blue-50 text-blue-600 hover:bg-blue-100')) }}
                                      transition-colors duration-150">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($material->type === 'link')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    @endif
                                </svg>
                                @if($material->type === 'link') Visit @else Download @endif
                            </a>
                        @else
                            <span class="text-xs text-gray-400">No file attached</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
