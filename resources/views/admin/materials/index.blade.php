@extends('layouts.admin')

@section('page-title', 'Manage Materials')
@section('title', 'Materials')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Learning Materials</h2>
            <p class="text-gray-500 text-sm mt-1">Manage e-books, documents, and resources for students</p>
        </div>
        <a href="{{ route('admin.materials.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-medium text-sm hover:bg-blue-700 transition-colors duration-150">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Material
        </a>
    </div>

    @if($materials->isEmpty())
        <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253\"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No Materials Yet</h3>
            <p class="text-gray-500 mb-6">Start adding learning materials for your students.</p>
            <a href="{{ route('admin.materials.create') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors duration-150">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Your First Material
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-gray-500">
                            <th class="px-6 py-3 font-medium">Title</th>
                            <th class="px-6 py-3 font-medium">Type</th>
                            <th class="px-6 py-3 font-medium">Course</th>
                            <th class="px-6 py-3 font-medium">Author</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($materials as $material)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0
                                        {{ $material->type === 'pdf' ? 'bg-red-100' : ($material->type === 'video' ? 'bg-purple-100' : ($material->type === 'link' ? 'bg-green-100' : 'bg-blue-100')) }}">
                                        <svg class="w-5 h-5 {{ $material->type === 'pdf' ? 'text-red-600' : ($material->type === 'video' ? 'text-purple-600' : ($material->type === 'link' ? 'text-green-600' : 'text-blue-600')) }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $material->title }}</p>
                                        @if($material->description)
                                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ Str::limit($material->description, 60) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                    {{ $material->type === 'pdf' ? 'bg-red-100 text-red-700' : ($material->type === 'video' ? 'bg-purple-100 text-purple-700' : ($material->type === 'link' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700')) }}">
                                    {{ ucfirst($material->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $material->course?->title ?? 'All Courses' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $material->author ?? '—' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($material->is_active)
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-500">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.materials.edit', $material) }}"
                                       class="px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-150">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.materials.destroy', $material) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete ' + @js($material->title) + '?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                           class="px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-150">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">
            {{ $materials->links() }}
        </div>
    @endif
</div>
@endsection
